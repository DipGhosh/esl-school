// src/libs/sneat-ui.js
export function useSneatUI() {
  if (typeof window === 'undefined') return;

  // iOS specific class
  if (/iPhone|iPad|iPod/i.test(navigator.userAgent)) {
    document.body.classList.add('ios');
  }

  const layoutMenuEls = document.querySelectorAll('#layout-menu');
  layoutMenuEls.forEach(el => {
    const menu = new window.Menu(el, {
      orientation: 'vertical',
      closeChildren: false,
    });
    window.Helpers.scrollToActive(false);
    window.Helpers.mainMenu = menu;
  });

  // Menu toggler
  document.querySelectorAll('.layout-menu-toggle').forEach(el => {
    el.addEventListener('click', e => {
      e.preventDefault();
      window.Helpers.toggleCollapsed();
    });
  });

  // Hover to show toggle
  const layoutMenu = document.getElementById('layout-menu');
  if (layoutMenu) {
    let timeout = null;
    layoutMenu.onmouseenter = () => {
      timeout = setTimeout(() => {
        if (!window.Helpers.isSmallScreen()) {
          document.querySelector('.layout-menu-toggle')?.classList.add('d-block');
        }
      }, window.Helpers.isSmallScreen() ? 0 : 300);
    };
    layoutMenu.onmouseleave = () => {
      clearTimeout(timeout);
      document.querySelector('.layout-menu-toggle')?.classList.remove('d-block');
    };
  }

  // Scroll shadow on menu
  const menuInner = document.querySelector('.menu-inner');
  const shadow = document.querySelector('.menu-inner-shadow');
  if (menuInner && shadow) {
    menuInner.addEventListener('ps-scroll-y', () => {
      shadow.style.display = menuInner.querySelector('.ps__thumb-y')?.offsetTop ? 'block' : 'none';
    });
  }

  // Bootstrap tooltips
  const tooltips = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
  tooltips.forEach(el => new bootstrap.Tooltip(el));

  // Accordion active class
  const accordionFn = e => {
    const item = e.target.closest('.accordion-item');
    if (!item) return;
    if (e.type === 'show.bs.collapse') item.classList.add('active');
    if (e.type === 'hide.bs.collapse') item.classList.remove('active');
  };

  document.querySelectorAll('.accordion').forEach(el => {
    el.addEventListener('show.bs.collapse', accordionFn);
    el.addEventListener('hide.bs.collapse', accordionFn);
  });

  // Helpers
  window.Helpers.setAutoUpdate(true);
  window.Helpers.initPasswordToggle?.();
  window.Helpers.initSpeechToText?.();

  // Collapse menu for non-small screens
  if (!window.Helpers.isSmallScreen()) {
    window.Helpers.setCollapsed(true, false);
  }
}
