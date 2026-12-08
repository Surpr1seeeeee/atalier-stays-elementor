#!/usr/bin/env python3
"""Create a flat ZIP archive that opens directly to index.html."""

from pathlib import Path
import sys
from zipfile import ZIP_DEFLATED, ZipFile


ROOT = Path(__file__).resolve().parents[1]
OUTPUT = ROOT / "dist" / "atelier-stays-html.zip"
FILES = (
    "index.html",
    "rooms.html",
    "about.html",
    "contact.html",
    "style.css",
    "README.md",
    "LICENSE",
    "script.js",
)


def main():
    OUTPUT.parent.mkdir(exist_ok=True)
    with ZipFile(OUTPUT, "w", ZIP_DEFLATED) as archive:
        for relative_path in FILES:
            path = ROOT / relative_path
            if not path.is_file():
                raise FileNotFoundError(f"Required site file is missing: {relative_path}")
            archive.write(path, relative_path)
    print(f"Built {OUTPUT.relative_to(ROOT)} ({OUTPUT.stat().st_size:,} bytes)")


if __name__ == "__main__":
    try:
        main()
    except (OSError, RuntimeError) as error:
        print(f"Could not package site: {error}", file=sys.stderr)
        sys.exit(1)
