(function () {
  'use strict';
  var button = document.querySelector('.lc-menu-toggle');
  var navigation = document.getElementById('primary-navigation');
  if (!button || !navigation) return;

  var submenuButtons = navigation.querySelectorAll('.lc-submenu-toggle');

  function closeSubmenus(except) {
    submenuButtons.forEach(function (submenuButton) {
      if (submenuButton === except) return;
      submenuButton.setAttribute('aria-expanded', 'false');
      submenuButton.closest('.menu-item-has-children').classList.remove('submenu-open');
    });
  }

  function setMenuOpen(open) {
    button.setAttribute('aria-expanded', String(open));
    navigation.classList.toggle('is-open', open);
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
