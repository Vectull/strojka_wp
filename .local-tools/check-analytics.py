from pathlib import Path
from playwright.sync_api import sync_playwright

html = '''<html><body><aside id="analytics-consent" hidden><button data-analytics-choice="granted">Accept</button><button data-analytics-choice="denied">Decline</button></aside><button id="analytics-preferences" hidden>Settings</button><a id="phone" href="tel:+79990000000">Phone</a><form id="lead"><input name="action" value="strojka_request"><input name="client_name" value="NOT_FOR_ANALYTICS"><input name="client_phone" value="NOT_FOR_ANALYTICS"></form><script>window.calls=[];window.ym=(...args)=>window.calls.push(args);window.LokusAnalyticsConfig={counter:123456};document.addEventListener('click',e=>{if(e.target.closest('a'))e.preventDefault()});document.addEventListener('submit',e=>e.preventDefault());</script></body></html>'''
with sync_playwright() as p:
    browser = p.chromium.launch()
    page = browser.new_page()
    tag_requests = []
    page.route('https://analytics-test.invalid/**', lambda route: route.fulfill(content_type='text/html',body=html))
    def stub_tag(route):
        tag_requests.append(route.request.url)
        route.fulfill(content_type='application/javascript',body='/* test stub: no network tracking */')
    page.route('https://mc.yandex.ru/**',stub_tag)
    def boot(url):
        page.goto(url)
        page.add_script_tag(path=str(Path('wp-content/themes/strojka/assets/analytics.js').resolve()))
    boot('https://analytics-test.invalid/')
    assert page.evaluate('window.calls.length') == 0 and not tag_requests
    page.get_by_text('Decline',exact=True).click()
    assert page.evaluate('window.calls.length') == 0
    page.get_by_text('Settings',exact=True).click()
    page.get_by_text('Accept',exact=True).click()
    page.wait_for_timeout(100)
    assert page.evaluate('window.calls.filter(a=>a[1]==="init").length') == 1
    page.locator('#phone').click()
    assert page.evaluate('window.calls.some(a=>a[1]==="reachGoal" && a[2]==="phone_click")')
    page.locator('#lead').dispatch_event('submit')
    saved = page.evaluate('sessionStorage.getItem("lokus_pending_goal")')
    assert 'lead_saved' in saved and 'NOT_FOR_ANALYTICS' not in saved
    boot('https://analytics-test.invalid/?request=saved')
    assert page.evaluate('window.calls.filter(a=>a[2]==="lead_saved").length') == 1
    boot('https://analytics-test.invalid/?request=saved')
    assert page.evaluate('window.calls.filter(a=>a[2]==="lead_saved").length') == 0
    page.get_by_text('Settings',exact=True).click()
    page.get_by_text('Decline',exact=True).click()
    before = page.evaluate('window.calls.length')
    page.locator('#phone').click()
    assert page.evaluate('window.calls.length') == before
    browser.close()
print('PASS: no analytics before consent, decline/accept/revoke, mocked initialization, phone goal, success-only deduplicated lead goal, no form values in event data. No real counter or form request used.')
