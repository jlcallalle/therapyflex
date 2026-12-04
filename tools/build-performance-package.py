"""Package only the performance runtime files, preserving WordPress-relative paths."""
from pathlib import Path
from zipfile import ZipFile, ZIP_DEFLATED
import hashlib

theme = Path(__file__).resolve().parents[1]
root = theme.parents[2]
files = [
    'functions.php', 'header.php', 'footer.php', 'front-page.php', 'page-servicios.php',
    'inc/performance.php', 'assets/css/style.css', 'assets/js/main.js',
    'assets/fonts/icomoon/style.css', 'assets/fonts/icomoon/fonts/icomoon-theme.woff',
    'assets/images/hero_bg_3-mobile.webp', 'assets/images/hero_bg_3.webp', 'assets/images/hero_bg_2.webp',
]
destination = root / 'despliegues/therapyflex-rendimiento-2026-12-03.zip'
destination.parent.mkdir(exist_ok=True)
with ZipFile(destination, 'w', ZIP_DEFLATED) as archive:
    for name in files:
        archive.write(theme / name, (theme / name).relative_to(root).as_posix())
with ZipFile(destination) as archive:
    assert archive.testzip() is None
    assert len(archive.namelist()) == len(files)
    for name in files:
        assert archive.read((theme / name).relative_to(root).as_posix()) == (theme / name).read_bytes()
print(f'{destination}\n{len(files)} files, {destination.stat().st_size} bytes\nSHA256 {hashlib.sha256(destination.read_bytes()).hexdigest()}')
