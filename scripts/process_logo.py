from collections import deque
from pathlib import Path

from PIL import Image

SRC = Path(r"C:\BELAJAR AJA\Project Berita UKMPK\logo ukmpk.jpg")
OUT = Path(r"C:\BELAJAR AJA\Project Berita UKMPK\public\images\logo-ukmpk.png")
OUT.parent.mkdir(parents=True, exist_ok=True)

THRESHOLD = 242
MAX_HEIGHT = 256

img = Image.open(SRC).convert("RGBA")
pixels = img.load()
w, h = img.size


def is_background(x: int, y: int) -> bool:
    r, g, b, _ = pixels[x, y]
    return r >= THRESHOLD and g >= THRESHOLD and b >= THRESHOLD


visited = set()
queue = deque([(0, 0), (w - 1, 0), (0, h - 1), (w - 1, h - 1)])

while queue:
    x, y = queue.popleft()
    if (x, y) in visited or x < 0 or y < 0 or x >= w or y >= h:
        continue
    if not is_background(x, y):
        continue
    visited.add((x, y))
    r, g, b, _ = pixels[x, y]
    pixels[x, y] = (r, g, b, 0)
    queue.extend([(x + 1, y), (x - 1, y), (x, y + 1), (x, y - 1)])

bbox = img.getbbox()
if bbox:
    img = img.crop(bbox)

# Hanya kecilkan jika terlalu besar; jangan paksa tinggi tetap (agar tidak gepeng)
if img.height > MAX_HEIGHT:
    ratio = MAX_HEIGHT / img.height
    new_w = max(1, int(round(img.width * ratio)))
    img = img.resize((new_w, MAX_HEIGHT), Image.Resampling.LANCZOS)

img.save(OUT, optimize=True)
print(f"Saved {OUT} ({img.width}x{img.height})")
