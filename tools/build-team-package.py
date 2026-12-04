"""Package the Nosotros team section, excluding local development tools."""
from pathlib import Path
from zipfile import ZipFile, ZIP_DEFLATED

theme = Path(__file__).resolve().parents[1]
root = theme.parents[2]
files = ['page-nosotros.php', 'assets/css/style.css'] + [
    f'assets/images/equipo/equipo-{person:02d}-hq-{size}.webp'
    for person in (1, 2) for size in (480, 960, 1440)
]
destination = root / 'despliegues/therapyflex-equipo-2026-12-03.zip'
destination.parent.mkdir(exist_ok=True)
with ZipFile(destination, 'w', ZIP_DEFLATED) as archive:
    for name in files:
        archive.write(theme / name, (theme / name).relative_to(root).as_posix())
with ZipFile(destination) as archive:
    assert archive.testzip() is None
    assert len(archive.namelist()) == len(files)
    for name in files:
        assert archive.read((theme / name).relative_to(root).as_posix()) == (theme / name).read_bytes()
print(f'{destination}\n{len(files)} files; {destination.stat().st_size} bytes; verified')
