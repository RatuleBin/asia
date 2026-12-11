(function () {
  'use strict';
  var button = document.querySelector('.lc-menu-toggle');
  var navigation = document.getElementById('primary-navigation');
  if (!button || !navigation) return;

  function setMenuOpen(open) {
    button.setAttribute('aria-expanded', String(open));
    navigation.classList.toggle('is-open', open);
  }

  button.addEventListener('click', function () {
    setMenuOpen(button.getAttribute('aria-expanded') !== 'true');
  });

  navigation.addEventListener('click', function (event) {
    if (event.target.closest('a') && window.matchMedia('(max-width: 1080px)').matches) {
      setMenuOpen(false);
    }
  });

  document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape' && button.getAttribute('aria-expanded') === 'true') {
      setMenuOpen(false);
      button.focus();
    }
  });

  document.addEventListener('click', function (event) {
    if (button.getAttribute('aria-expanded') === 'true' &&
        !navigation.contains(event.target) && !button.contains(event.target)) {
      setMenuOpen(false);
    }
  });

  window.addEventListener('resize', function () {
    if (!window.matchMedia('(max-width: 1080px)').matches) {
      setMenuOpen(false);
    }
  });
})();
