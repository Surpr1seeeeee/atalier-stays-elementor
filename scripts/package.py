#!/usr/bin/env python3
"""Build a portfolio archive and standalone archives for each demo site."""

from pathlib import Path
from zipfile import ZIP_DEFLATED, ZipFile


ROOT = Path(__file__).resolve().parents[1]
DIST = ROOT / "dist"
SITES = {
    "apartments": "hearth-and-key-apartments",
    "cleaning": "goodwell-cleaning",
    "venues": "rowan-house-venue",
    "clinic": "stillwell-dental",
}


def add_file(archive: ZipFile, path: Path, archive_name: Path) -> None:
    archive.write(path, archive_name.as_posix())


def build_portfolio() -> None:
    archive_path = DIST / "fieldwork-website-concepts.zip"
    with ZipFile(archive_path, "w", ZIP_DEFLATED) as archive:
        for path in (ROOT / "index.html", ROOT / "style.css", ROOT / "README.md", ROOT / "LICENSE"):
            add_file(archive, path, path.relative_to(ROOT))
        for site_name in SITES:
            site_dir = ROOT / "sites" / site_name
            for path in sorted(site_dir.iterdir()):
                if path.is_file():
                    add_file(archive, path, path.relative_to(ROOT))
        add_file(archive, ROOT / "sites" / "language.js", Path("sites/language.js"))


def build_site(site_name: str, archive_name: str) -> None:
    site_dir = ROOT / "sites" / site_name
    archive_path = DIST / f"{archive_name}.zip"
    with ZipFile(archive_path, "w", ZIP_DEFLATED) as archive:
        for filename in ("index.html", "style.css", "script.js", "translations.js", "README.md"):
            path = site_dir / filename
            if filename == "index.html":
                html = path.read_text().replace('src="../language.js"', 'src="language.js"')
                archive.writestr(filename, html, compress_type=ZIP_DEFLATED)
            else:
                add_file(archive, path, Path(filename))
        add_file(archive, ROOT / "sites" / "language.js", Path("language.js"))
        add_file(archive, ROOT / "LICENSE", Path("LICENSE"))


def main() -> None:
    DIST.mkdir(exist_ok=True)
    build_portfolio()
    for site_name, archive_name in SITES.items():
        build_site(site_name, archive_name)
    print(f"Built {len(SITES) + 1} archives in {DIST.relative_to(ROOT)}/")


if __name__ == "__main__":
    main()
