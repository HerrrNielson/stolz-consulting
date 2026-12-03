# -*- coding: utf-8 -*-
"""Erzeugt Favicon und App-Icons: weißes „S“ (Source Serif 4, 600) auf goldenem Rund.

Aufruf im Projektordner:  python tools/make_icons.py
Benötigt (nur für dieses Werkzeug):  fonttools, brotli, Pillow
Der Buchstabe steht als Pfad im SVG (keine Schrift-Abhängigkeit); die PNG/ICO-Dateien werden
aus demselben Pfad gezeichnet. Bei Änderungen ICON_VERSION in build.py erhöhen und
die ?v=-Angaben in site.webmanifest anpassen (Browser-Cache).
"""
from pathlib import Path

from fontTools.pens.basePen import BasePen
from fontTools.pens.boundsPen import BoundsPen
from fontTools.pens.svgPathPen import SVGPathPen
from fontTools.pens.transformPen import TransformPen
from fontTools.ttLib import TTFont
from fontTools.varLib.instancer import instantiateVariableFont
from PIL import Image, ImageDraw

ROOT = Path(__file__).resolve().parent.parent
IMG = ROOT / "assets" / "img"
FONT = ROOT / "assets" / "fonts" / "source-serif-4-normal-latin.woff2"

GOLD = "#8f6934"    # --gold-deep: Weiß darauf ≈ 5:1, auch bei 16 px klar
WHITE = "#ffffff"
SIZE = 512          # Koordinatensystem des SVG
LETTER = 0.66       # Höhe des Buchstabens relativ zur Kantenlänge


class FlatPen(BasePen):
    """Zerlegt die Kurven in Polygonzüge (zum Zeichnen mit Pillow)."""

    def __init__(self, glyphs):
        super().__init__(glyphs)
        self.contours = []

    def _moveTo(self, p):
        self.contours.append([p])

    def _lineTo(self, p):
        self.contours[-1].append(p)

    def _curveToOne(self, p1, p2, p3):
        p0 = self.contours[-1][-1]
        for i in range(1, 25):
            t = i / 24
            u = 1 - t
            self.contours[-1].append(tuple(
                u * u * u * p0[k] + 3 * u * u * t * p1[k] + 3 * u * t * t * p2[k] + t * t * t * p3[k] for k in (0, 1)))


def letter():
    """Glyphe „S“, mittig in SIZE x SIZE (y nach unten)."""
    font = TTFont(FONT)
    axes = {a.axisTag: a.defaultValue for a in font["fvar"].axes}
    axes["wght"] = 600
    if "opsz" in axes:
        axes["opsz"] = next(a.minValue for a in font["fvar"].axes if a.axisTag == "opsz")
    font = instantiateVariableFont(font, axes)
    glyphs = font.getGlyphSet()
    glyph = glyphs[font.getBestCmap()[ord("S")]]
    bounds = BoundsPen(glyphs)
    glyph.draw(bounds)
    x0, y0, x1, y1 = bounds.bounds
    s = SIZE * LETTER / (y1 - y0)
    matrix = (s, 0, 0, -s, SIZE / 2 - s * (x0 + x1) / 2, SIZE / 2 + s * (y0 + y1) / 2)
    svg = SVGPathPen(glyphs, ntos=lambda v: f"{round(v, 1):g}")
    glyph.draw(TransformPen(svg, matrix))
    flat = FlatPen(glyphs)
    glyph.draw(TransformPen(flat, matrix))
    if len(flat.contours) != 1:
        raise SystemExit("Glyphe hat mehr als eine Kontur – Zeichenroutine anpassen")
    return svg.getCommands(), flat.contours[0]


def fill_nonzero(size, points):
    """Maske mit „nonzero“-Füllregel wie im SVG: Die Glyphe überschneidet sich an den Serifen
    selbst, ImageDraw.polygon ließe dort Löcher."""
    edges = [(a, b) for a, b in zip(points, points[1:] + points[:1]) if a[1] != b[1]]
    mask = Image.new("L", (size, size), 0)
    draw = ImageDraw.Draw(mask)
    for row in range(size):
        y = row + 0.5
        hits = sorted((a[0] + (y - a[1]) * (b[0] - a[0]) / (b[1] - a[1]), 1 if b[1] > a[1] else -1)
                      for a, b in edges if min(a[1], b[1]) <= y < max(a[1], b[1]))
        wind = 0
        for x, d in hits:
            if not wind:
                start = x
            wind += d
            if not wind and round(x) > round(start):
                draw.line((round(start), row, round(x) - 1, row), fill=255)
    return mask


def render(px, points, round_=True, scale=1.0):
    """Zeichnet das Icon in px x px (stark überabgetastet). round_=False: vollflächig deckend."""
    big = px * 16 if px <= 96 else px * 8
    f = big / SIZE
    img = Image.new("RGB", (big, big), GOLD)
    c = SIZE / 2
    img.paste(WHITE, mask=fill_nonzero(big, [((c + (x - c) * scale) * f, (c + (y - c) * scale) * f) for x, y in points]))
    if not round_:
        return img.resize((px, px), Image.LANCZOS)
    mask = Image.new("L", (big, big), 0)
    ImageDraw.Draw(mask).ellipse((0, 0, big - 1, big - 1), fill=255)
    # Rand ohne dunklen Saum: Farbe und Deckung getrennt verkleinern
    out = img.resize((px, px), Image.LANCZOS).convert("RGBA")
    out.putalpha(mask.resize((px, px), Image.LANCZOS))
    return out


def main():
    path, points = letter()
    (IMG / "favicon.svg").write_text(
        f'<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 {SIZE} {SIZE}">'
        f'<circle cx="{SIZE // 2}" cy="{SIZE // 2}" r="{SIZE // 2}" fill="{GOLD}"/>'
        f'<path fill="{WHITE}" d="{path}"/></svg>\n', encoding="utf-8")
    for name, px in (("favicon-48.png", 48), ("favicon-96.png", 96), ("icon-192.png", 192), ("icon-512.png", 512)):
        render(px, points).save(IMG / name, optimize=True)
    # iOS rundet selbst ab und füllt Transparenz schwarz -> deckendes Quadrat, Buchstabe etwas kleiner
    render(180, points, round_=False, scale=0.9).save(IMG / "apple-touch-icon.png", optimize=True)
    frames = [render(px, points) for px in (16, 32, 48)]
    frames[-1].save(ROOT / "favicon.ico", format="ICO", sizes=[(16, 16), (32, 32), (48, 48)], append_images=frames[:-1])
    print("Icons geschrieben.")


if __name__ == "__main__":
    main()
