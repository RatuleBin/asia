(function () {
  'use strict';
  // Reveal key content gently as it enters the viewport. If IntersectionObserver
  // is unavailable, content stays visible and fully usable.
  var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (!reduceMotion && 'IntersectionObserver' in window) {
    var revealTargets = document.querySelectorAll(
      'main.lakecare-page > section, .lc-team-card, .lc-home-card, .lc-about-us-list-card, .lc-offering-card, .cp-toc, .cp-doc-card'
    );
    var revealObserver = new IntersectionObserver(function (entries, observer) {
      entries.forEach(function (entry) {
        if (!entry.isIntersecting) return;
        entry.target.classList.add('lc-reveal-visible');
        observer.unobserve(entry.target);
      });
    }, { root: null, rootMargin: '0px 0px -8% 0px', threshold: 0.08 });
    revealTargets.forEach(function (target) {
      target.classList.add('lc-reveal');
      revealObserver.observe(target);
    });
  }

  var button = document.querySelector('.lc-menu-toggle');
  var navigation = document.getElementById('primary-navigation');
  if (!button || !navigation) return;

  var submenuButtons = navigation.querySelectorAll('.lc-submenu-toggle');

  function closeSubmenus(except) {
    submenuButtons.forEach(function (submenuButton) {
      if (submenuButton === except) return;
      submenuButton.setAttribute('aria-expanded', 'false');
      submenuButton.setAttribute('aria-label', 'Show CARE Next pathways');
      submenuButton.closest('.menu-item-has-children').classList.remove('submenu-open');
    });
  }

  function setMenuOpen(open) {
    button.setAttribute('aria-expanded', String(open));
    navigation.classList.toggle('is-open', open);
    var menuLabel = button.querySelector('.lc-menu-toggle-label');
    if (menuLabel) menuLabel.textContent = open ? 'Close menu' : 'Menu';
    if (!open) closeSubmenus();
  }

  button.addEventListener('click', function () {
    setMenuOpen(button.getAttribute('aria-expanded') !== 'true');
  });

  submenuButtons.forEach(function (submenuButton) {
    submenuButton.addEventListener('click', function () {
      var open = submenuButton.getAttribute('aria-expanded') !== 'true';
      closeSubmenus(submenuButton);
      submenuButton.setAttribute('aria-expanded', String(open));
      submenuButton.setAttribute('aria-label', open ? 'Hide CARE Next pathways' : 'Show CARE Next pathways');
      submenuButton.closest('.menu-item-has-children').classList.toggle('submenu-open', open);
    });
  });

  navigation.addEventListener('click', function (event) {
    if (event.target.closest('a') && window.matchMedia('(max-width: 1080px)').matches) {
      setMenuOpen(false);
    }
  });

  document.addEventListener('keydown', function (event) {
    if (event.key !== 'Escape') return;
    var expandedSubmenu = navigation.querySelector('.lc-submenu-toggle[aria-expanded="true"]');
    if (expandedSubmenu) {
      closeSubmenus();
      expandedSubmenu.focus();
      return;
    }
    if (button.getAttribute('aria-expanded') === 'true') {
      setMenuOpen(false);
      button.focus();
    }
  });

  document.addEventListener('click', function (event) {
    if (!event.target.closest('.menu-item-has-children')) closeSubmenus();
    if (button.getAttribute('aria-expanded') === 'true' &&
        !navigation.contains(event.target) && !button.contains(event.target)) {
      setMenuOpen(false);
    }
  });

  window.addEventListener('resize', function () {
    if (!window.matchMedia('(max-width: 1080px)').matches) setMenuOpen(false);
  });
})();
