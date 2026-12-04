"""Build the icon font used by theme templates; full font remains a fallback."""
from pathlib import Path
import re
from fontTools import subset

root = Path(__file__).resolve().parents[1]
style_path = root / 'assets/fonts/icomoon/style.css'
style = style_path.read_text(encoding='utf-8')
used = set()
for path in list(root.rglob('*.php')) + list((root / 'assets/js').glob('main*.js')):
    used.update(re.findall(r'\bicon-[a-zA-Z0-9_-]+', path.read_text(encoding='utf-8')))
codes = set()
for name, code in re.findall(r'\.(icon-[\w-]+):before\s*\{\s*content:\s*"\\([0-9a-fA-F]+)";', style):
    if name in used:
        codes.add(int(code, 16))
if not codes:
    raise RuntimeError('No icon codepoints found')
options = subset.Options()
options.flavor = 'woff'
font = subset.load_font(str(root / 'assets/fonts/icomoon/fonts/icomoon.ttf'), options)
subsetter = subset.Subsetter(options=options)
subsetter.populate(unicodes=codes)
subsetter.subset(font)
subset.save_font(font, str(root / 'assets/fonts/icomoon/fonts/icomoon-theme.woff'), options)
declaration = '\n/* Theme subset: icons outside this range keep the complete font above. */\n@font-face {\n  font-family: "icomoon";\n  src: url("fonts/icomoon-theme.woff?v=1") format("woff");\n  font-weight: normal;\n  font-style: normal;\n  font-display: swap;\n  unicode-range: ' + ', '.join(f'U+{code:X}' for code in sorted(codes)) + ';\n}\n'
style = re.sub(r'\n/\* Theme subset:.*?\n}\n', '\n', style, flags=re.S)
position = style.index('\n[class^=')
style_path.write_text(style[:position] + declaration + style[position:], encoding='utf-8')
print(f'{len(codes)} codepoints; {len(used)} referenced class names')
