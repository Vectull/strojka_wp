import json
import sys
from pathlib import Path
from playwright.sync_api import sync_playwright

base = sys.argv[1] if len(sys.argv)>1 else 'http://127.0.0.1:8085/'
items = json.loads(Path('.local-tools/service-catalog.json').read_text(encoding='utf-8'))
with sync_playwright() as p:
    args = ['--host-resolver-rules=MAP cb502860-wordpress-hzc7l.tw1.ru 92.53.96.201'] if base.startswith('https://cb502860-wordpress-hzc7l.tw1.ru') else []
    browser = p.chromium.launch(args=args)
    page = browser.new_page(viewport={'width':1440,'height':1000},reduced_motion='reduce')
    errors = []
    page.on('pageerror',lambda error: errors.append(str(error)))
    assert page.goto(base,wait_until='domcontentloaded').status == 200
    page.locator('.carousel-next').wait_for(state='visible')
    assert page.locator('.carousel-track>.card').count() == 8
    titles = page.locator('.carousel-track>.card h3').all_text_contents()
    assert len(set(titles)) == 8
    assert set(item['title'] for item in items).issubset(set(titles))
    assert page.locator('.carousel-dots button').count() == 8
    first = page.locator('.carousel-track>.card h3').first.inner_text()
    for _ in range(8):
        page.get_by_role('button',name='Следующая услуга',exact=True).click()
        page.wait_for_timeout(30)
    assert page.locator('.carousel-track>.card h3').first.inner_text() == first
    page.get_by_role('button',name='Показать услугу 6',exact=True).click()
    assert page.locator('.carousel-track>.card h3').first.inner_text() == 'Спил деревьев и корчевание'
    page.locator('#services').screenshot(path='.local-tools/catalog-expanded-desktop.png')
    page.set_viewport_size({'width':390,'height':844})
    assert not page.evaluate('document.documentElement.scrollWidth>innerWidth')
    assert page.locator('select[name="service"] option').count() == 9
    page.locator('#services').screenshot(path='.local-tools/catalog-expanded-mobile.png')
    assert page.locator('script[src*="metrika"]').count() == 0
    for item in items:
        url = base.rstrip('/') + '/uslugi/' + item['slug'] + '/'
        assert page.goto(url,wait_until='domcontentloaded').status == 200, url
        assert page.locator('h1').inner_text() == item['title']
        assert page.title() == item['seo_title']
        assert page.locator('meta[name="description"]').get_attribute('content') == item['seo_description']
        assert page.locator('link[rel="canonical"]').get_attribute('href') == url
    assert not errors, errors
    browser.close()
print('PASS: 8 unique services, full carousel cycle, dots, mobile, request options, 7 service URLs and metadata; analytics inactive.')
