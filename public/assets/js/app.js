/* Global initialisation, loaded on every page. Page-specific code lives in js/pages/. */
document.addEventListener('DOMContentLoaded', () => {
  window.ICARS.ui.init();

  const shell = document.getElementById('app-shell');
  const toggle = document.getElementById('sidebar-toggle');
  const backdrop = document.getElementById('sidebar-backdrop');
  if (!shell || !toggle || !backdrop) return;

  const mobileNav = window.matchMedia('(max-width: 960px)');
  const setOpen = (open) => {
    shell.classList.toggle('is-nav-open', open && mobileNav.matches);
    toggle.setAttribute('aria-expanded', String(open && mobileNav.matches));
    toggle.setAttribute('aria-label', open && mobileNav.matches ? 'Close navigation' : 'Open navigation');
    document.body.classList.toggle('nav-open', open && mobileNav.matches);
  };

  toggle.addEventListener('click', () => setOpen(!shell.classList.contains('is-nav-open')));
  backdrop.addEventListener('click', () => setOpen(false));
  shell.querySelectorAll('.app-sidebar a').forEach((link) => link.addEventListener('click', () => setOpen(false)));
  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && shell.classList.contains('is-nav-open')) setOpen(false);
  });
  mobileNav.addEventListener('change', () => setOpen(false));
});
