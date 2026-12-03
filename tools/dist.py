# -*- coding: utf-8 -*-
"""
Baut die Website und legt alles, was ausgeliefert wird, in dist/ ab (für Cloudflare Workers).

    python tools/dist.py

Cloudflare führt das bei jedem Push auf main aus (Build command), danach `npx wrangler deploy`,
das dist/ laut wrangler.jsonc hochlädt. Quell- und Werkzeugdateien landen nicht in dist/.
_headers und _redirects ersetzen Header und Weiterleitungen aus .htaccess (Apache wird hier nicht genutzt).
"""
import shutil
import sys
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent
DIST = ROOT / "dist"
sys.path.insert(0, str(ROOT))

# Nicht ausliefern: Quellen, Werkzeuge, Apache/PHP-Dateien, lokale Ordner
EXCLUDE = {
    ".git", ".github", ".claude", ".hallmark", ".wrangler", "dist", "node_modules",
    "i18n", "tools", "__pycache__",
    "build.py", "mapdata.py", "README.md", ".gitignore", ".htaccess", "contact.php",
    "wrangler.jsonc", "package.json", "package-lock.json",
}

# Wie die RewriteRule in .htaccess: frühere russische Version auf die Startseite
REDIRECTS = """/ru / 301
/ru/* / 301
"""

# Gleiche Werte wie in .htaccess (CSP-Hash bei Änderung des Inline-Skripts in build.py an beiden Stellen anpassen)
HEADERS = """\
/*
  X-Content-Type-Options: nosniff
  Referrer-Policy: strict-origin-when-cross-origin
  X-Frame-Options: DENY
  Permissions-Policy: camera=(), microphone=(), geolocation=(), payment=(), interest-cohort=()
  Content-Security-Policy: default-src 'self'; script-src 'self' 'sha256-qOhFsq0QMV2REqNwk5hGH5bZE9SkX6gt6yeyKdYPv+U='; style-src 'self'; img-src 'self' data:; font-src 'self'; connect-src 'self'; form-action 'self'; base-uri 'self'; object-src 'none'; frame-ancestors 'none'

/assets/fonts/*
  Cache-Control: public, max-age=31536000, immutable

/assets/css/*
  Cache-Control: public, max-age=604800

/assets/js/*
  Cache-Control: public, max-age=604800

/assets/img/*
  Cache-Control: public, max-age=2592000
"""


def main():
    import build
    build.main()

    if DIST.exists():
        shutil.rmtree(DIST)
    DIST.mkdir()
    for item in ROOT.iterdir():
        if item.name in EXCLUDE:
            continue
        if item.is_dir():
            shutil.copytree(item, DIST / item.name, ignore=shutil.ignore_patterns("__pycache__", "*.pyc"))
        else:
            shutil.copy2(item, DIST / item.name)
    (DIST / "_headers").write_text(HEADERS, encoding="utf-8")
    (DIST / "_redirects").write_text(REDIRECTS, encoding="utf-8")
    print("dist/ fertig:", sum(1 for p in DIST.rglob("*") if p.is_file()), "Dateien")


if __name__ == "__main__":
    main()
