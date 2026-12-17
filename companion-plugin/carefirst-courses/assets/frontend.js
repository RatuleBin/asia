/* CareFirst Courses: enroll modal + Stripe Checkout redirect + notices. No dependencies. */
(function () {
  'use strict';
  var cfg = window.CareFirstLMS;
  if (!cfg) return;
  var t = cfg.i18n;
  var root = document.getElementById('cfl-root');
  if (!root) return;

  /* ---------- toast notices (?carefirst_notice=...) ---------- */
  function toast(msg, kind) {
    var el = document.createElement('div');
    el.className = 'cfl-toast cfl-toast-' + (kind || 'info');
    el.setAttribute('role', 'status');
    el.textContent = msg;
    root.appendChild(el);
    setTimeout(function () { el.classList.add('cfl-toast-out'); }, 7000);
    setTimeout(function () { el.remove(); }, 7600);
  }
  try {
    var params = new URLSearchParams(window.location.search);
    var n = params.get('carefirst_notice');
    if (n && t[n]) {
      toast(t[n], (n === 'paid' || n === 'demo') ? 'ok' : 'info');
      params.delete('carefirst_notice');
      var qs = params.toString();
      history.replaceState(null, '', window.location.pathname + (qs ? '?' + qs : '') + window.location.hash);
    }
  } catch (e) { /* ignore */ }

  /* ---------- API ---------- */
  function checkout(payload) {
    // Guests get a cached copy of the page, whose nonce may be expired: sending it would be rejected (403).
    var headers = { 'Content-Type': 'application/json' };
    if (cfg.loggedIn && cfg.nonce) headers['X-WP-Nonce'] = cfg.nonce;
    return fetch(cfg.rest + 'checkout', {
      method: 'POST',
      credentials: 'same-origin',
      headers: headers,
      body: JSON.stringify(payload)
    }).then(function (r) {
      return r.json().catch(function () { return {}; }).then(function (data) { return { ok: r.ok, data: data }; });
    });
  }

  function go(courseId, extra, onError, onDone) {
    var payload = Object.assign({ course: courseId, return_url: window.location.href.split('#')[0] }, extra || {});
    checkout(payload).then(function (res) {
      if (res.ok && res.data.url) { window.location.href = res.data.url; return; }
      if (res.data && res.data.redirect) { window.location.href = res.data.redirect; return; }
      onError(res.data || {});
      if (onDone) onDone();
    }).catch(function () { onError({ message: t.error }); if (onDone) onDone(); });
  }

  /* ---------- modal ---------- */
  var lastFocus = null;
  function closeModal() {
    var m = document.getElementById('cfl-modal');
    if (m) m.remove();
    document.documentElement.classList.remove('cfl-lock');
    if (lastFocus) lastFocus.focus();
  }

  function field(id, label, type, required, value) {
    var wrap = document.createElement('label');
    wrap.className = 'cfl-field';
    var span = document.createElement('span'); span.textContent = label;
    var input = document.createElement('input');
    input.type = type; input.id = id; input.name = id; input.required = !!required;
    if (value) input.value = value;
    input.autocomplete = id === 'cfl-email' ? 'email' : id === 'cfl-name' ? 'name' : id === 'cfl-phone' ? 'tel' : 'off';
    wrap.appendChild(span); wrap.appendChild(input);
    return wrap;
  }

  function openModal(courseId, title, isFree) {
    closeModal();
    lastFocus = document.activeElement;
    var overlay = document.createElement('div');
    overlay.id = 'cfl-modal'; overlay.className = 'cfl-overlay';
    overlay.setAttribute('role', 'dialog'); overlay.setAttribute('aria-modal', 'true'); overlay.setAttribute('aria-labelledby', 'cfl-title');
    var card = document.createElement('div'); card.className = 'cfl-modal';

    var close = document.createElement('button');
    close.type = 'button'; close.className = 'cfl-close'; close.setAttribute('aria-label', t.close); close.innerHTML = '&times;';
    close.addEventListener('click', closeModal);

    var h = document.createElement('h2'); h.id = 'cfl-title'; h.textContent = t.title + ' ' + title;
    var form = document.createElement('form'); form.noValidate = false;
    form.appendChild(field('cfl-name', t.name, 'text', true));
    form.appendChild(field('cfl-email', t.email, 'email', true));
    form.appendChild(field('cfl-phone', t.phone, 'tel', false));
    var err = document.createElement('p'); err.className = 'cfl-error'; err.setAttribute('role', 'alert'); err.hidden = true;
    var btn = document.createElement('button'); btn.type = 'submit'; btn.className = 'cfl-btn cfl-btn-block'; btn.textContent = isFree ? t.freeContinue : (cfg.demo ? t.demoContinue : t.continue);
    var note = document.createElement('p'); note.className = 'cfl-note'; note.textContent = isFree ? t.freeNote : (cfg.demo ? t.demoNote : t.note);
    form.appendChild(err); form.appendChild(btn); form.appendChild(note);

    form.addEventListener('submit', function (e) {
      e.preventDefault();
      err.hidden = true; btn.disabled = true; btn.textContent = t.working;
      go(courseId, {
        name: form.elements['cfl-name'].value.trim(),
        email: form.elements['cfl-email'].value.trim(),
        phone: form.elements['cfl-phone'].value.trim()
      }, function (data) {
        err.textContent = data.message || t.error;
        if (data.login) {
          var a = document.createElement('a'); a.href = data.login; a.textContent = ' ' + t.signin;
          err.appendChild(a);
        }
        err.hidden = false;
      }, function () { btn.disabled = false; btn.textContent = isFree ? t.freeContinue : (cfg.demo ? t.demoContinue : t.continue); });
    });

    card.appendChild(close); card.appendChild(h); card.appendChild(form);
    overlay.appendChild(card);
    overlay.addEventListener('mousedown', function (e) { if (e.target === overlay) closeModal(); });
    document.body.appendChild(overlay);
    document.documentElement.classList.add('cfl-lock');
    form.elements['cfl-name'].focus();
  }

  document.addEventListener('keydown', function (e) { if (e.key === 'Escape') closeModal(); });

  /* ---------- standalone student registration ---------- */
  document.addEventListener('submit', function (e) {
    var form = e.target.closest('[data-carefirst-register]');
    if (!form) return;
    e.preventDefault();
    var button = form.querySelector('button[type="submit"]');
    var message = form.querySelector('.cfl-register-message');
    button.disabled = true;
    message.hidden = true;
    fetch(cfg.rest + 'register', {
      method: 'POST', credentials: 'same-origin',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ name: form.elements['name'].value.trim(), email: form.elements['email'].value.trim() })
    }).then(function (r) { return r.json().then(function (data) { return { ok: r.ok, data: data }; }); })
      .then(function (res) {
        message.textContent = res.data.message || t.error;
        message.hidden = false;
        if (res.data.login) {
          var link = document.createElement('a'); link.href = res.data.login; link.textContent = ' ' + t.signin; message.appendChild(link);
        }
        if (res.ok && res.data.created) form.reset();
      }).catch(function () { message.textContent = t.error; message.hidden = false; })
      .then(function () { button.disabled = false; });
  });

  /* ---------- triggers ---------- */
  document.addEventListener('click', function (e) {
    var btn = e.target.closest('[data-carefirst-enroll]');
    if (!btn) return;
    e.preventDefault();
    var id = btn.getAttribute('data-carefirst-enroll');
    var title = btn.getAttribute('data-carefirst-title') || '';
    var isFree = btn.getAttribute('data-carefirst-free') === '1';
    if (cfg.loggedIn) {
      // Signed-in students skip the form.
      var original = btn.innerHTML;
      btn.disabled = true; btn.setAttribute('aria-busy', 'true');
      go(id, {}, function (data) { toast(data.message || t.error, 'error'); }, function () { btn.disabled = false; btn.removeAttribute('aria-busy'); btn.innerHTML = original; });
    } else {
      openModal(id, title, isFree);
    }
  });
})();
