from pathlib import Path
from playwright.sync_api import sync_playwright

root = Path(__file__).resolve().parents[1]
assets = root / 'wp-content/themes/strojka/assets'
logo = (assets / 'lokus-logo.svg').read_text(encoding='utf-8')
(assets / 'lokus-logo-footer.svg').write_text(logo.replace('#20231f', '#f5f5ec'), encoding='utf-8')
footer = root / 'wp-content/themes/strojka/footer.php'
footer.write_text(footer.read_text(encoding='utf-8').replace('/assets/lokus-logo.svg', '/assets/lokus-logo-footer.svg'), encoding='utf-8')
icon = (assets / 'lokus-icon.svg').read_text(encoding='utf-8')
with sync_playwright() as p:
    browser = p.chromium.launch()
    page = browser.new_page()
    for size in (32, 180, 512):
        page.set_viewport_size({'width': size, 'height': size})
        page.set_content('<style>html,body{margin:0}svg{display:block;width:100vw;height:100vh}</style>' + icon)
        page.screenshot(path=str(assets / f'lokus-icon-{size}.png'))
    page.goto('http://127.0.0.1:8085/', wait_until='networkidle')
    assert page.locator('.site-brand img').get_attribute('alt') == 'Локус'
    assert page.locator('link[rel="icon"]').count() >= 2
    for width in (1440, 390, 320):
        page.set_viewport_size({'width': width, 'height': 900})
        page.screenshot(path=str(root / f'.local-tools/timeweb-logo-{width}.png'))
        assert page.evaluate('document.documentElement.scrollWidth <= innerWidth'), width
        assert page.locator('.site-brand img').is_visible()
    browser.close()
print('Brand assets rendered; icons, header and responsive layout verified.')
