#!/usr/bin/env python3
"""Bundle the prototype into one self-contained HTML file.

The output (standalone.html) has its CSS, JS and portrait inlined, so it can
be sent to the client as a single file (WhatsApp, email) and opened offline.
Fonts still come from Google Fonts when online; system fonts are used otherwise.

Usage: python3 prototype/build-standalone.py
"""
import base64
from pathlib import Path

root = Path(__file__).resolve().parent
html = (root / "index.html").read_text(encoding="utf-8")
css = (root / "assets/css/prototype.css").read_text(encoding="utf-8")
js = (root / "assets/js/prototype.js").read_text(encoding="utf-8")
img = base64.b64encode((root / "assets/img/doctor.webp").read_bytes()).decode()
data_uri = f"data:image/webp;base64,{img}"

replacements = {
    '<link rel="stylesheet" href="assets/css/prototype.css">': f"<style>\n{css}\n</style>",
    '<script src="assets/js/prototype.js" defer></script>': f"<script>\n{js}\n</script>",
    '<link rel="preload" as="image" href="assets/img/doctor.webp">\n': "",
    '<meta property="og:image" content="assets/img/doctor.webp">\n': "",
    'src="assets/img/doctor.webp"': f'src="{data_uri}"',
}
for old, new in replacements.items():
    if old not in html:
        raise SystemExit(f"build-standalone: expected snippet not found: {old[:60]}")
    html = html.replace(old, new)

out = root / "standalone.html"
out.write_text(html, encoding="utf-8")
print(f"wrote {out} ({out.stat().st_size / 1024:.0f} KB)")
