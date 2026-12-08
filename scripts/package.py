#!/usr/bin/env python3
"""Build installable theme and Elementor-template zip files."""

from pathlib import Path
import subprocess
import sys
from zipfile import ZIP_DEFLATED, ZipFile


ROOT = Path(__file__).resolve().parents[1]
DIST = ROOT / "dist"


def tracked_files():
    output = subprocess.check_output(
        ["git", "-C", str(ROOT), "ls-files", "-co", "--exclude-standard", "-z"]
    )
    return [Path(path.decode()) for path in output.split(b"\0") if path]


def add_file(archive, path, archive_path):
    source = ROOT / path
    if source.is_file():
        archive.write(source, archive_path.as_posix())


def build_theme(files):
    target = DIST / "atelier-stays-theme.zip"
    with ZipFile(target, "w", ZIP_DEFLATED) as archive:
        for path in files:
            if path.parts[0] in {".git", "dist", "elementor", "scripts"} or path == Path(".gitignore"):
                continue
            add_file(archive, path, Path("atelier-stays") / path)
    return target


def build_elementor_templates(files):
    target = DIST / "atelier-stays-elementor-templates.zip"
    with ZipFile(target, "w", ZIP_DEFLATED) as archive:
        for path in files:
            if path.parts[:2] == ("elementor", "templates") or path == Path("elementor/README.md"):
                add_file(archive, path, Path("atelier-stays-elementor") / path.relative_to("elementor"))
    return target


def main():
    DIST.mkdir(exist_ok=True)
    files = tracked_files()
    outputs = (build_theme(files), build_elementor_templates(files))
    for output in outputs:
        print(f"Built {output.relative_to(ROOT)} ({output.stat().st_size:,} bytes)")


if __name__ == "__main__":
    try:
        main()
    except (OSError, subprocess.CalledProcessError) as error:
        print(f"Packaging failed: {error}", file=sys.stderr)
        sys.exit(1)
