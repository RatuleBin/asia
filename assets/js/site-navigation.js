(function () {
  'use strict';
  var button = document.querySelector('.lc-menu-toggle');
  var navigation = document.getElementById('primary-navigation');
  if (!button || !navigation) return;

  button.addEventListener('click', function () {
    var isOpen = button.getAttribute('aria-expanded') === 'true';
    button.setAttribute('aria-expanded', String(!isOpen));
    navigation.classList.toggle('is-open', !isOpen);
  });

  navigation.addEventListener('click', function (event) {
    if (event.target.closest('a') && window.matchMedia('(max-width: 920px)').matches) {
      button.setAttribute('aria-expanded', 'false');
      navigation.classList.remove('is-open');
    }
  });

  window.addEventListener('resize', function () {
    if (!window.matchMedia('(max-width: 920px)').matches) {
      button.setAttribute('aria-expanded', 'false');
      navigation.classList.remove('is-open');
    }
  });
})();
