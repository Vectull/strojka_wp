import sys
from playwright.sync_api import sync_playwright, expect

base = sys.argv[1] if len(sys.argv) > 1 else 'http://127.0.0.1:8085/'
with sync_playwright() as p:
    args = ['--host-resolver-rules=MAP cb502860-wordpress-hzc7l.tw1.ru 92.53.96.201'] if base.startswith('https://cb502860-wordpress-hzc7l.tw1.ru') else []
    browser = p.chromium.launch(args=args)
    page = browser.new_page(viewport={'width':390,'height':844}, reduced_motion='reduce')
    errors = []
    page.on('pageerror', lambda error: errors.append(str(error)))
    assert page.goto(base, wait_until='domcontentloaded').status == 200
    toggle = page.get_by_role('button', name='Открыть меню', exact=True)
    toggle.wait_for(state='visible')
    assert not page.locator('.site-header-bottom').is_visible()
    assert page.locator('.site-phone').get_attribute('href') == 'tel:+79993897700'
    duplicates = page.evaluate('''() => { const ids = [...document.querySelectorAll('[id]')].map(e=>e.id).filter(Boolean); return ids.filter((id,i)=>ids.indexOf(id)!==i); }''')
    assert not duplicates, duplicates
    page.locator('.site-header').screenshot(path='.local-tools/mobile-header.png')
    menu = page.locator('#mobile-menu')
    toggle.click()
    assert menu.is_visible() and toggle.get_attribute('aria-expanded') == 'true'
    assert page.locator('.mobile-menu-close').evaluate('el=>el===document.activeElement')
    assert menu.locator('.mobile-contact-email').get_attribute('href') == 'mailto:kursroman@yandex.ru'
    assert menu.locator('.mobile-menu-services a').count() == page.locator('.carousel-track>.card').count()
    page.screenshot(path='.local-tools/mobile-menu-open.png')
    page.keyboard.press('Shift+Tab')
    assert menu.evaluate('el=>el.contains(document.activeElement)')
    page.keyboard.press('Tab')
    assert menu.evaluate('el=>el.contains(document.activeElement)')
    page.keyboard.press('Escape')
    expect(menu).not_to_be_visible()
    expect(toggle).to_have_attribute('aria-expanded', 'false')
    assert toggle.evaluate('el=>el===document.activeElement')
    toggle.click(); page.mouse.click(10,200)
    assert not menu.is_visible()
    toggle.click(); menu.locator('.mobile-nav-list a').first.click()
    assert not menu.is_visible()
    toggle.click(); page.locator('.mobile-menu-close').click()
    assert not menu.is_visible()
    for width in [320,768,800]:
        page.set_viewport_size({'width':width,'height':844})
        assert toggle.is_visible()
        assert not page.evaluate('document.documentElement.scrollWidth>innerWidth'), width
        toggle.click()
        assert menu.is_visible()
        page.set_viewport_size({'width':1440,'height':1000})
        page.wait_for_function('!document.documentElement.classList.contains("mobile-menu-open")')
        assert not menu.is_visible()
        assert not toggle.is_visible()
        assert page.locator('.site-header-bottom').is_visible()
        assert not page.evaluate('document.documentElement.classList.contains("mobile-menu-open")')
    page.goto(base.rstrip('/') + '/vakansii/', wait_until='domcontentloaded')
    page.set_viewport_size({'width':390,'height':844})
    page.get_by_role('button',name='Открыть меню',exact=True).click()
    assert page.locator('#mobile-menu').is_visible()
    assert not errors, errors
    fallback = browser.new_page(viewport={'width':390,'height':844}, java_script_enabled=False)
    fallback.goto(base, wait_until='domcontentloaded')
    assert fallback.locator('.site-nav').is_visible()
    assert not fallback.locator('.mobile-menu-toggle').is_visible()
    browser.close()
print('PASS: compact header, menu, keyboard/focus, Escape, backdrop, links, close button, resize, 320/768/800px, desktop, vacancies, unique IDs and no-JS fallback. No forms submitted.')
