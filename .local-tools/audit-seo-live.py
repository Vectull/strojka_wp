"""Read-only SEO checks; never submits forms or changes indexing."""
import json
import urllib.request
import urllib.error
from html.parser import HTMLParser
from pathlib import Path

BASE = 'https://cb502860-wordpress-hzc7l.tw1.ru'
urllib.request.install_opener(urllib.request.build_opener(urllib.request.ProxyHandler({})))
class Parser(HTMLParser):
    def __init__(self):
        super().__init__(); self.h1 = 0; self.titles = []; self.meta = {}; self.canonical = []; self.images_without_alt = 0; self.schema = []; self.tag = ''
    def handle_starttag(self, tag, attrs):
        a = dict(attrs)
        if tag == 'h1': self.h1 += 1
        if tag == 'title': self.tag = 'title'
        if tag == 'meta': self.meta[a.get('name', a.get('property', ''))] = a.get('content', '')
        if tag == 'link' and a.get('rel') == 'canonical': self.canonical.append(a['href'])
        if tag == 'img' and 'alt' not in a: self.images_without_alt += 1
        if tag == 'script' and a.get('type') == 'application/ld+json': self.tag = 'schema'
    def handle_data(self, data):
        if self.tag == 'title': self.titles.append(data)
        if self.tag == 'schema': self.schema.append(json.loads(data))
    def handle_endtag(self, tag):
        if tag in ['title', 'script']: self.tag = ''
def get(url):
    try: r = urllib.request.urlopen(url, timeout=30)
    except urllib.error.HTTPError as error: r = error
    body = r.read().decode('utf-8'); return r.status, dict(r.headers), body

report = {'date': '2026-12-02', 'site': BASE, 'pages': []}
titles, descriptions = [], []
for path in ['/', '/vakansii/', '/uslugi/stroitelstvo-domov/', '/uslugi/fundamenty-i-zemlyanye-raboty/', '/uslugi/blagoustroystvo-uchastka/', '/uslugi/krovelnye-raboty/', '/uslugi/stroitelstvo-srubov/', '/uslugi/teplyy-shov/', '/uslugi/spil-derevev/', '/uslugi/betonnaya-ploshchadka-pod-avtomobil/']:
    status, headers, body = get(BASE + path)
    p = Parser(); p.feed(body)
    title = ''.join(p.titles); desc = p.meta.get('description', '')
    assert status == 200 and p.h1 == 1, (path, status, p.h1)
    assert title and desc and len(p.canonical) == 1 and p.canonical[0] == BASE + path
    assert p.schema and p.images_without_alt == 0
    assert 'noindex' in p.meta.get('robots', '')
    assert 'noindex' in headers.get('X-Robots-Tag', headers.get('x-robots-tag', ''))
    assert '127.0.0.1' not in body and 'ТУЛАСТРОЙГРУПП' not in body
    titles.append(title); descriptions.append(desc)
    report['pages'].append({'path':path,'status':status,'title':title,'description':desc,'h1':p.h1,'canonical':p.canonical[0],'images_without_alt':p.images_without_alt,'schema_types':[item['@type'] for item in p.schema[0]['@graph']]})
assert len(titles) == len(set(titles)) and len(descriptions) == len(set(descriptions))
status, _, robots = get(BASE + '/robots.txt'); assert status == 200 and 'Disallow: /' in robots
report['robots'] = robots
status, _, _ = get(BASE + '/wp-sitemap.xml'); assert status == 404
report['sitemap_status'] = status
status, _, body = get(BASE + '/seo-audit-not-existing/'); assert status == 404
p = Parser(); p.feed(body); assert 'noindex' in p.meta.get('robots', '')
class Redirect(urllib.request.HTTPRedirectHandler):
    def redirect_request(self, req, fp, code, msg, headers, newurl):
        report['http_redirect'] = {'code':code,'destination':newurl}
        return super().redirect_request(req, fp, code, msg, headers, newurl)
opener = urllib.request.build_opener(urllib.request.ProxyHandler({}), Redirect())
with opener.open(BASE.replace('https:', 'http:') + '/', timeout=30) as r: r.read()
assert report['http_redirect'] == {'code':301,'destination':BASE + '/'}
Path('.local-tools/seo-audit.json').write_text(json.dumps(report,ensure_ascii=False,indent=2)+'\n',encoding='utf-8')
print('PASS: 10 pages, unique metadata, canonical, schema, H1, alt, 404, HTTPS 301, test robots/noindex. Sitemap intentionally disabled.')
