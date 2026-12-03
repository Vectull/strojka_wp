import json
import struct
import sys
from pathlib import Path
from playwright.sync_api import sync_playwright

root = Path(__file__).resolve().parents[1]
items = json.loads((root / '.local-tools/service-photos.json').read_text(encoding='utf-8'))
base = sys.argv[1] if len(sys.argv) > 1 else 'http://127.0.0.1:8085/'
for path in list((root / 'wp-content/themes/strojka/assets').glob('service-photo-*.webp')) + list((root / 'wp-content/uploads').rglob('service-photo-*.webp')):
    data = path.read_bytes()
    assert data[:4] == b'RIFF' and data[8:12] == b'WEBP', path
    offset = 12
    while offset + 8 <= len(data):
        kind = data[offset:offset + 4]
        size = struct.unpack_from('<I', data, offset + 4)[0]
        assert kind in (b'VP8 ', b'VP8L', b'VP8X', b'ALPH'), (path, kind)
        offset += 8 + size + size % 2
    assert offset == len(data), path
assert len(list((root / 'wp-content/themes/strojka/assets').glob('service-photo-*.webp'))) == 8
with sync_playwright() as p:
    browser = p.chromium.launch()
    page = browser.new_page(viewport={'width': 1440, 'height': 1000}, reduced_motion='reduce')
    assert page.goto(base, wait_until='domcontentloaded').status == 200
    images = page.locator('.carousel-track .card-image > img')
    assert images.count() == 8
    images.evaluate_all('(images) => images.forEach(img => img.loading = "eager")')
    page.wait_for_function('Array.from(document.querySelectorAll(".carousel-track .card-image > img")).every(img => img.complete && img.naturalWidth > 0)')
    actual = images.evaluate_all('(images) => images.map(img => ({src:img.currentSrc,alt:img.alt}))')
    for item in items:
        assert any(item['file'].removesuffix('.webp') in img['src'] and img['alt'] == item['alt'] for img in actual), item['key']
    assert page.locator('.catalog-image-note').is_visible()
    for width in (1440, 390):
        page.set_viewport_size({'width': width, 'height': 1000})
        page.locator('#services').screenshot(path=str(root / f'.local-tools/timeweb-photos-{width}.png'))
        assert page.evaluate('document.documentElement.scrollWidth <= innerWidth')
    gallery = browser.new_page(viewport={'width': 1200, 'height': 850})
    cards = ''.join(f'<figure><img src="{base.rstrip("/")}/wp-content/themes/strojka/assets/{item["file"]}"><figcaption>{item["key"]}</figcaption></figure>' for item in items)
    gallery.set_content('<style>body{margin:0;padding:16px;background:#f3f4fb;display:grid;grid-template-columns:repeat(4,1fr);gap:12px}figure{margin:0}img{width:100%;display:block;aspect-ratio:3/2;object-fit:cover}figcaption{padding:8px;font:14px Arial}</style>' + cards)
    gallery.wait_for_function('Array.from(document.images).every(img => img.complete && img.naturalWidth > 0)')
    gallery.screenshot(path=str(root / '.local-tools/timeweb-photos-gallery.png'), full_page=True)
    browser.close()
print('PASS: 8 WebP images, metadata-free sources and local thumbnails, loaded media, alt text and responsive carousel.')
