/* Local rendering/interaction check; never submits the form or contacts WordPress. */
const { spawn } = require('node:child_process');
const fs = require('node:fs');
const os = require('node:os');
const path = require('node:path');
const assert = require('node:assert/strict');
const { pathToFileURL } = require('node:url');

async function main() {
  const preview = process.argv[2];
  const success = process.argv[4] === 'success';
  if (!preview || !fs.existsSync(preview)) throw new Error('Pass the local HTML preview path.');
  const output = process.argv[3] || path.join(os.tmpdir(), 'therapyflex-5k-previews');
  fs.mkdirSync(output, { recursive: true });
  const profile = fs.mkdtempSync(path.join(os.tmpdir(), 'tf5k-chrome-'));
  const chrome = spawn(process.env.CHROME_PATH || 'C:/Program Files/Google/Chrome/Application/chrome.exe', [
    '--headless', '--disable-gpu', '--no-first-run', '--no-default-browser-check',
    '--allow-file-access-from-files', '--remote-debugging-pipe', '--user-data-dir=' + profile,
  ], { windowsHide: true, stdio: ['ignore', 'ignore', 'pipe', 'pipe', 'pipe'] });
  let sequence = 0, buffer = '';
  let diagnostics = '';
  chrome.stderr.on('data', chunk => { diagnostics = (diagnostics + chunk.toString()).slice(-3000); });
  const pending = new Map();
  chrome.stdio[4].on('data', chunk => {
    buffer += chunk.toString();
    let separator;
    while ((separator = buffer.indexOf('\0')) >= 0) {
      const data = JSON.parse(buffer.slice(0, separator)); buffer = buffer.slice(separator + 1);
      if (pending.has(data.id)) {
        const entry = pending.get(data.id); pending.delete(data.id); clearTimeout(entry.timer);
        data.error ? entry.reject(new Error(JSON.stringify(data.error))) : entry.resolve(data.result);
      }
    }
  });
  const call = (method, params = {}, sessionId) => new Promise((resolve, reject) => {
    const id = ++sequence;
    const timer = setTimeout(() => { pending.delete(id); reject(new Error('Timed out: ' + method + '\n' + diagnostics)); }, 15000);
    pending.set(id, { resolve, reject, timer });
    chrome.stdio[3].write(JSON.stringify({ id, method, params, ...(sessionId ? { sessionId } : {}) }) + '\0');
  });
  try {
    const { targetId } = await call('Target.createTarget', { url: 'about:blank' });
    const { sessionId } = await call('Target.attachToTarget', { targetId, flatten: true });
    const tab = (method, params) => call(method, params, sessionId);
    const evaluate = async expression => {
      const value = await tab('Runtime.evaluate', { expression, returnByValue: true, awaitPromise: true });
      if (value.exceptionDetails) throw new Error(JSON.stringify(value.exceptionDetails));
      return value.result.value;
    };
    await tab('Page.enable');
    await tab('Network.enable');
    // Shared header contains analytics and hosted fonts; keep previews entirely local.
    await tab('Network.setBlockedURLs', { urls: ['http://*', 'https://*'] });
    await tab('Emulation.setDeviceMetricsOverride', { width: 1100, height: 900, deviceScaleFactor: 1, mobile: false });
    await tab('Page.navigate', { url: pathToFileURL(path.resolve(preview)).href });
    await evaluate(`new Promise(resolve => { const done = () => Promise.all(Array.from(document.images, img => img.decode().catch(() => {}))).then(() => resolve(true)); if (document.readyState === 'complete') done(); else window.addEventListener('load', done, {once:true}); })`);
    assert.equal(await evaluate('document.querySelector(".tf5k-shell").getBoundingClientRect().width'), 820);
    assert.equal(await evaluate('document.querySelectorAll("main").length'), 1);
    assert.equal(await evaluate('document.querySelectorAll(".site-navbar").length'), 1);
    assert.equal(await evaluate('document.querySelectorAll(".site-footer").length'), 1);
    assert.equal(await evaluate('document.querySelectorAll(".tf5k-brand, .tf5k-footer").length'), 0);
    assert.equal(await evaluate('document.querySelector(".site-navbar").contains(document.querySelector(".tf5k-shell"))'), false);
    assert.equal(await evaluate('Array.from(document.images).every(img => img.naturalWidth > 0)'), true);
    if (success) {
      assert.equal(await evaluate('document.querySelector(".tf5k-form")'), null);
      assert.equal(await evaluate('document.querySelector(".tf5k-success h2").textContent'), '¡Felicidades!');
      assert.equal(await evaluate('document.querySelector(".tf5k-success-price del").textContent'), 'S/ 50.00');
      assert.equal(await evaluate('document.querySelector(".tf5k-success-price strong").textContent'), 'S/ 40.00');
      assert.match(await evaluate('document.querySelector(".tf5k-success-cta").href'), /^https:\/\/wa\.me\/51920830776\?/);
      assert.equal(await evaluate('document.activeElement.id'), 'tf5k-feedback');
    } else {
    assert.equal(await evaluate('document.querySelector("[name=promociones]").checked'), false);
    assert.equal(await evaluate('document.querySelector("[name=privacidad]").checked'), false);
    assert.equal(await evaluate('document.querySelector(".tf5k-form").checkValidity()'), false);
    const valid = await evaluate(`(() => { document.getElementById('tf5k-name').value='María Pérez'; document.getElementById('tf5k-phone').value='+51 999 888 777'; document.querySelector('[name=privacidad]').checked=true; return document.querySelector('.tf5k-form').checkValidity(); })()`);
    assert.equal(valid, true, 'Browser validation rejects a valid Peruvian phone');
    assert.equal(await evaluate('document.querySelectorAll("[name=participante]").length'), 2);
    assert.equal(await evaluate('document.querySelector("[name=participante][value=vale]")'), null);
    await evaluate(`document.querySelector('[name=participante][value=corredor]').click()`);
    assert.equal(await evaluate('document.querySelector(".tf5k-submit").textContent'), 'OBTENER MI BENEFICIO');
    await evaluate(`document.querySelector('[name=participante][value=vecino]').click(); document.querySelector('.tf5k-form').reset();`);
    }
    for (const [name, width, mobile] of [['desktop', 1100, false], ['mobile', 390, true]]) {
      await tab('Emulation.setDeviceMetricsOverride', { width, height: 900, deviceScaleFactor: 1, mobile });
      await evaluate('new Promise(resolve => requestAnimationFrame(() => requestAnimationFrame(resolve)))');
      assert.equal(await evaluate('document.documentElement.scrollWidth <= window.innerWidth'), true, name + ' overflows horizontally');
      if (mobile) {
        await evaluate(`document.querySelector('.site-menu-toggle').click()`);
        assert.equal(await evaluate('document.body.classList.contains("offcanvas-menu")'), true);
        assert.equal(await evaluate('document.querySelector(".site-menu-toggle").getAttribute("aria-expanded")'), 'true');
        await evaluate(`document.querySelector('.site-mobile-menu-close button').click()`);
        assert.equal(await evaluate('document.body.classList.contains("offcanvas-menu")'), false);
      }
      const metrics = await tab('Page.getLayoutMetrics');
      const size = metrics.cssContentSize;
      const screenshot = await tab('Page.captureScreenshot', { format: 'png', captureBeyondViewport: true, clip: { x: 0, y: 0, width: size.width, height: size.height, scale: 1 } });
      fs.writeFileSync(path.join(output, '5k-comas-' + (success ? 'success-' : '') + name + '.png'), Buffer.from(screenshot.data, 'base64'));
      if (success) {
        const bounds = await evaluate(`(() => { const r=document.getElementById('registro').getBoundingClientRect(); return {x:r.left+scrollX,y:r.top+scrollY,width:r.width,height:r.height,scale:1}; })()`);
        const card = await tab('Page.captureScreenshot', { format: 'png', captureBeyondViewport: true, clip: bounds });
        fs.writeFileSync(path.join(output, '5k-comas-success-card-' + name + '.png'), Buffer.from(card.data, 'base64'));
      }
    }
    console.log(success
      ? 'PASS: desktop/mobile success card, prices, WhatsApp destination, focus and hidden form. No form submitted.'
      : 'PASS: desktop/mobile layout, images, empty-form rejection, valid-phone acceptance, unchecked consent, optional marketing, two participant options. No form submitted.');
    console.log(output);
  } finally {
    chrome.kill();
    for (const entry of pending.values()) clearTimeout(entry.timer);
  }
}
main().catch(error => { console.error(error); process.exitCode = 1; });
