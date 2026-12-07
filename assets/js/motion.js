/* Local, silent motion films. No background downloads until playback is needed. */
(() => {
  'use strict';
  const preference = window.matchMedia('(prefers-reduced-motion: reduce)');
  const saveData = Boolean(navigator.connection && navigator.connection.saveData);
  const globallyStopped = () => document.documentElement.classList.contains('a11y-stop-motion');
  const players = [...document.querySelectorAll('[data-motion-video]')].map(video => {
    const button = document.querySelector(`[data-motion-toggle="${video.id}"]`);
    const state = { video, button, visible: false, userPaused: false, failed: false };
    const update = () => {
      if (!button) return;
      const playing = !video.paused && !video.ended;
      button.textContent = playing ? button.dataset.pauseLabel : button.dataset.playLabel;
      button.setAttribute('aria-pressed', String(playing));
    };
    video.addEventListener('play', () => {
      if (globallyStopped() || document.hidden) video.pause();
      update();
    });
    video.addEventListener('pause', update);
    video.addEventListener('ended', update);
    video.addEventListener('error', () => {
      state.failed = true;
      update();
      if (button) {
        button.disabled = true;
        button.textContent = 'Video unavailable — explore the photos instead';
      }
    });
    if (button) {
      button.hidden = false;
      button.addEventListener('click', () => {
        if (globallyStopped()) return;
        if (video.paused) {
          state.userPaused = false;
          video.play().catch(update);
        } else {
          state.userPaused = true;
          video.pause();
        }
      });
    }
    // Native controls remain available, including fullscreen and seeking.
    video.addEventListener('pause', () => {
      if (state.visible && !document.hidden && !preference.matches && !globallyStopped()) {
        state.userPaused = true;
      }
    });
    return state;
  });
  const maybeAutoplay = state => {
    if (state.video.hasAttribute('data-motion-autoplay') && state.visible && !state.userPaused && !state.failed && !preference.matches && !saveData && !document.hidden && !globallyStopped()) {
      state.video.play().catch(() => {});
    }
  };
  if ('IntersectionObserver' in window) {
    const observer = new IntersectionObserver(entries => entries.forEach(entry => {
      const state = players.find(item => item.video === entry.target);
      if (!state) return;
      state.visible = entry.isIntersecting;
      if (state.visible) maybeAutoplay(state);
      else state.video.pause();
    }), { threshold: 0.25 });
    players.forEach(({ video }) => observer.observe(video));
  }
  const syncPreferences = () => players.forEach(state => {
    if (preference.matches || globallyStopped() || document.hidden) state.video.pause();
    // Explicit play remains possible with OS reduced motion; autoplay does not.
    if (state.button) {
      state.button.disabled = globallyStopped() || state.failed;
      state.button.title = globallyStopped() ? 'Motion is stopped in accessibility settings' : '';
    }
  });
  preference.addEventListener('change', syncPreferences);
  document.addEventListener('visibilitychange', syncPreferences);
  new MutationObserver(syncPreferences).observe(document.documentElement, { attributes: true, attributeFilter: ['class'] });
  syncPreferences();
})();

/* Architectural hero: pause survives viewport / preference changes. */
(() => {
  'use strict';
  const scene = document.getElementById('heroBuildScene');
  const button = document.getElementById('heroBuildToggle');
  if (!scene || !button) return;
  const reduced = matchMedia('(prefers-reduced-motion: reduce)');
  let userPaused = false;
  let visible = true;
  const sync = () => {
    const stopped = reduced.matches || document.documentElement.classList.contains('a11y-stop-motion');
    scene.classList.toggle('is-still', stopped);
    scene.classList.toggle('is-paused', userPaused || !visible || document.hidden);
    button.disabled = stopped;
    button.textContent = stopped ? 'Animation off' : userPaused ? 'Play animation' : 'Pause animation';
    button.setAttribute('aria-pressed', String(userPaused || stopped));
  };
  button.addEventListener('click', () => { userPaused = !userPaused; sync(); });
  reduced.addEventListener('change', sync);
  document.addEventListener('visibilitychange', sync);
  new MutationObserver(sync).observe(document.documentElement, { attributes: true, attributeFilter: ['class'] });
  if ('IntersectionObserver' in window) new IntersectionObserver(entries => {
    visible = entries[0].isIntersecting;
    sync();
  }, { threshold: 0.1 }).observe(scene);
  sync();
})();
