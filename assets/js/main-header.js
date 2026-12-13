document.addEventListener("DOMContentLoaded", function () {
  const gallery = document.getElementById("galeria");
  const lightbox = document.getElementById("tfLightbox");
  if (!gallery || !lightbox || typeof lightbox.showModal !== "function") return;
  const cards = Array.from(gallery.querySelectorAll(".tf-gallery-item"));
  const items = cards.map(card => card.querySelector("img"));
  const image = document.getElementById("tfLightboxImage");
  const caption = document.getElementById("tfLightboxCaption");
  const counter = document.getElementById("tfLightboxCounter");
  const close = document.getElementById("tfLightboxClose");
  const next = document.getElementById("tfNext");
  const prev = document.getElementById("tfPrev");
  const toggle = gallery.querySelector(".tf-gallery-toggle");
  if (!items.length || !image || !caption || !counter || !close || !next || !prev) return;
  let currentIndex = 0;
  let trigger = null;
  let touchStart = null;
  function show(index) {
    currentIndex = (index + items.length) % items.length;
    const source = items[currentIndex];
    image.src = source.dataset.full || source.src;
    image.alt = source.alt;
    caption.textContent = cards[currentIndex].querySelector(".tf-gallery-caption").textContent.trim();
    counter.textContent = `${currentIndex + 1} de ${items.length}`;
  }
  cards.forEach((card, index) => {
    const button = card.querySelector(".tf-gallery-open");
    button.setAttribute("aria-label", `Ampliar foto: ${items[index].alt}`);
    button.setAttribute("aria-haspopup", "dialog");
    button.addEventListener("click", () => {
      trigger = button;
      show(index);
      lightbox.showModal();
      document.body.classList.add("tf-gallery-modal-open");
      close.focus();
    });
  });
  if (toggle && cards.length > 6) {
    gallery.classList.add("tf-gallery--ready");
    toggle.hidden = false;
    toggle.addEventListener("click", () => {
      const expanded = gallery.classList.toggle("tf-gallery--expanded");
      toggle.setAttribute("aria-expanded", String(expanded));
      toggle.textContent = expanded ? "Ver menos fotos" : "Ver más fotos";
      if (!expanded) gallery.scrollIntoView({ block: "start" });
    });
  }
  close.addEventListener("click", () => lightbox.close());
  next.addEventListener("click", () => show(currentIndex + 1));
  prev.addEventListener("click", () => show(currentIndex - 1));
  lightbox.addEventListener("click", event => {
    if (event.target === lightbox) lightbox.close();
  });
  lightbox.addEventListener("close", () => {
    document.body.classList.remove("tf-gallery-modal-open");
    touchStart = null;
    if (trigger) trigger.focus();
  });
  lightbox.addEventListener("keydown", event => {
    if (event.key === "ArrowRight" || event.key === "ArrowLeft") {
      event.preventDefault();
      show(currentIndex + (event.key === "ArrowRight" ? 1 : -1));
    }
  });
  image.addEventListener("touchstart", event => {
    touchStart = event.touches.length === 1 ? { x: event.touches[0].clientX, y: event.touches[0].clientY } : null;
  }, { passive: true });
  image.addEventListener("touchmove", event => {
    if (event.touches.length !== 1) touchStart = null;
  }, { passive: true });
  image.addEventListener("touchcancel", () => { touchStart = null; });
  image.addEventListener("touchend", event => {
    if (!touchStart || !event.changedTouches.length) return;
    const dx = event.changedTouches[0].clientX - touchStart.x;
    const dy = event.changedTouches[0].clientY - touchStart.y;
    touchStart = null;
    if (Math.abs(dx) > 50 && Math.abs(dx) > Math.abs(dy)) show(currentIndex + (dx < 0 ? 1 : -1));
  }, { passive: true });
});
