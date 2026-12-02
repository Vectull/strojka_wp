(() => {
  const header = document.querySelector('.site-header');
  const toggle = header?.querySelector('.mobile-menu-toggle');
  const menu = document.querySelector('#mobile-menu');
  if (!header || !toggle || !menu || typeof menu.showModal !== 'function') return;
  const mobile = window.matchMedia('(max-width: 800px)');
  header.classList.add('has-mobile-menu');
  document.documentElement.classList.add('mobile-menu-enabled');
  const close = () => { if (menu.open) menu.close(); };
  toggle.addEventListener('click', () => {
    if (!mobile.matches) return;
    if (menu.open) return close();
    menu.showModal();
    toggle.setAttribute('aria-expanded', 'true');
    document.documentElement.classList.add('mobile-menu-open');
  });
  menu.querySelector('.mobile-menu-close').addEventListener('click', close);
  menu.addEventListener('keydown', event => {
    if (event.key !== 'Tab') return;
    const controls = Array.from(menu.querySelectorAll('a[href],button:not([disabled]),input:not([type="hidden"]),select,textarea,[tabindex]:not([tabindex="-1"])')).filter(element => element.getClientRects().length && !element.disabled);
    const first = controls[0];
    const last = controls[controls.length - 1];
    if (event.shiftKey && document.activeElement === first) {
      event.preventDefault(); last.focus();
    } else if (!event.shiftKey && document.activeElement === last) {
      event.preventDefault(); first.focus();
    }
  });
  menu.addEventListener('close', () => {
    toggle.setAttribute('aria-expanded', 'false');
    document.documentElement.classList.remove('mobile-menu-open');
    if (mobile.matches) toggle.focus({preventScroll:true});
  });
  menu.addEventListener('click', event => {
    if (event.target.closest('a[href]')) return close();
    if (event.target !== menu) return;
    const rect = menu.getBoundingClientRect();
    if (event.clientX < rect.left || event.clientX > rect.right || event.clientY < rect.top || event.clientY > rect.bottom) close();
  });
  mobile.addEventListener('change', event => { if (!event.matches) close(); });
})();
