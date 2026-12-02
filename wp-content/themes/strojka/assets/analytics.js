(() => {
  const config = window.LokusAnalyticsConfig;
  const banner = document.getElementById('analytics-consent');
  const preferences = document.getElementById('analytics-preferences');
  if (!config?.counter || !banner || !preferences) return;
  const counter = Number(config.counter);
  let choice = null;
  let started = false;
  const storage = {
    get(key, session = false) { try { return (session ? sessionStorage : localStorage).getItem(key); } catch { return null; } },
    set(key, value, session = false) { try { (session ? sessionStorage : localStorage).setItem(key, value); } catch { /* In-memory choice still works. */ } },
    remove(key) { try { sessionStorage.removeItem(key); } catch { /* Unavailable storage. */ } }
  };
  const goal = name => { if (choice === 'granted' && started) window.ym(counter, 'reachGoal', name); };
  const checkSuccess = () => {
    let pending;
    try { pending = JSON.parse(storage.get('lokus_pending_goal', true) || 'null'); } catch { return; }
    if (!pending) return;
    storage.remove('lokus_pending_goal');
    if (Date.now() - pending.time > 300000) return;
    const query = new URLSearchParams(location.search);
    const key = pending.goal === 'lead_saved' ? 'request' : pending.goal === 'callback_saved' ? 'quick' : 'application';
    if (query.get(key) === 'saved') goal(pending.goal);
  };
  const start = () => {
    if (started) return;
    started = true;
    window.ym = window.ym || function () { (window.ym.a = window.ym.a || []).push(arguments); };
    window.ym.l = Date.now();
    const script = document.createElement('script');
    script.async = true;
    script.src = 'https://mc.yandex.ru/metrika/tag.js';
    document.head.append(script);
    // No session replay, click map or automatic tracking of phone/email link contents.
    window.ym(counter, 'init', {webvisor: false, clickmap: false, trackLinks: false, accurateTrackBounce: true, defer: true});
    const clean = url => { try { const u = new URL(url); return u.origin + u.pathname; } catch { return ''; } };
    window.ym(counter, 'hit', clean(location.href), {referer: clean(document.referrer)});
    checkSuccess();
  };
  const choose = value => {
    choice = value;
    storage.set('lokus_analytics_consent', value);
    banner.hidden = true;
    if (value === 'granted') start();
    else {
      storage.remove('lokus_pending_goal');
      if (started) { window.ym(counter, 'destruct'); started = false; }
    }
  };
  choice = storage.get('lokus_analytics_consent');
  preferences.hidden = false;
  preferences.addEventListener('click', () => { banner.hidden = false; });
  banner.querySelectorAll('[data-analytics-choice]').forEach(button => button.addEventListener('click', () => choose(button.dataset.analyticsChoice)));
  if (choice === 'granted') start(); else if (choice !== 'denied') banner.hidden = false;
  document.addEventListener('click', event => {
    const link = event.target.closest('a[href]');
    if (!link) return;
    const href = link.getAttribute('href');
    if (href.startsWith('tel:')) goal('phone_click');
    else if (href.startsWith('mailto:')) goal('email_click');
    else if (link.classList.contains('messenger-telegram')) goal('telegram_click');
    else if (link.classList.contains('messenger-max')) goal('max_click');
  });
  document.addEventListener('submit', event => {
    const form = event.target;
    if (choice !== 'granted' || form.elements.action?.value !== 'strojka_request') return;
    const kind = form.elements.lead_kind?.value;
    const name = kind === 'footer' ? 'callback_saved' : ['application', 'application_page'].includes(kind) ? 'job_application_saved' : 'lead_saved';
    storage.set('lokus_pending_goal', JSON.stringify({goal: name, time: Date.now()}), true);
  });
})();
