/* CareFirst Courses: student dashboard. No dependencies. All text is inserted with textContent (never innerHTML). */
(function () {
  'use strict';
  var cfg = window.CareFirstDash;
  var app = document.getElementById('cfd-app');
  if (!cfg || !app) return;

  /* ---------------------------------------------------------------- helpers */
  var SVG = {
    play: 'M8 5v14l11-7z', doc: 'M6 2h9l5 5v15H6zM14 2v6h6', file: 'M12 3v12m0 0l-4-4m4 4l4-4M5 21h14',
    check: 'M5 12l5 5 9-9', lock: 'M7 11V8a5 5 0 0110 0v3M5 11h14v10H5z', quiz: 'M9 9a3 3 0 115 2c-1 1-2 1.5-2 3M12 18v.01',
    menu: 'M4 6h16M4 12h16M4 18h16', back: 'M15 5l-7 7 7 7', next: 'M9 5l7 7-7 7', home: 'M3 11l9-8 9 8M5 10v10h14V10',
    logout: 'M15 4h4v16h-4M10 8l-4 4 4 4M6 12h12', award: 'M12 15a6 6 0 100-12 6 6 0 000 12zM8.5 14L7 22l5-3 5 3-1.5-8'
  };
  function icon(name, size) {
    var s = size || 18;
    var ns = 'http://www.w3.org/2000/svg';
    var svg = document.createElementNS(ns, 'svg');
    svg.setAttribute('viewBox', '0 0 24 24'); svg.setAttribute('width', s); svg.setAttribute('height', s);
    svg.setAttribute('fill', name === 'play' ? 'currentColor' : 'none'); svg.setAttribute('stroke', 'currentColor');
    svg.setAttribute('stroke-width', '2'); svg.setAttribute('stroke-linecap', 'round'); svg.setAttribute('stroke-linejoin', 'round');
    svg.setAttribute('aria-hidden', 'true'); svg.setAttribute('class', 'cfd-ico');
    var p = document.createElementNS(ns, 'path'); p.setAttribute('d', SVG[name] || SVG.doc); svg.appendChild(p);
    return svg;
  }
  function h(tag, attrs, kids) {
    var el = document.createElement(tag);
    if (attrs) Object.keys(attrs).forEach(function (k) {
      var v = attrs[k];
      if (v === null || v === undefined || v === false) return;
      if (k === 'class') el.className = v;
      else if (k === 'text') el.textContent = v;
      else if (k.indexOf('on') === 0) el.addEventListener(k.slice(2), v);
      else el.setAttribute(k, v === true ? '' : v);
    });
    (kids || []).forEach(function (c) { if (c === null || c === undefined || c === false) return; el.appendChild(typeof c === 'string' ? document.createTextNode(c) : c); });
    return el;
  }
  function clear(el) { while (el.firstChild) el.removeChild(el.firstChild); }
  function api(path, opts) {
    opts = opts || {};
    var headers = { 'X-WP-Nonce': cfg.nonce };
    if (opts.body) headers['Content-Type'] = 'application/json';
    return fetch(cfg.rest + path, { method: opts.method || 'GET', credentials: 'same-origin', headers: headers, body: opts.body, keepalive: !!opts.keepalive })
      .then(function (r) { return r.json().then(function (d) { if (!r.ok) throw d; return d; }); });
  }

  /* ------------------------------------------------------------------ state */
  var me = null;           // { user, courses, progress, homeUrl, preview }
  var store = {};          // slug -> { done:{}, quiz:{}, seconds:0, last:'' }
  var route = { slug: '', lesson: '' };
  var drawerOpen = false;
  var saveTimers = {};

  function pstate(slug) {
    if (!store[slug]) store[slug] = { done: {}, quiz: {}, seconds: 0, last: '' };
    var s = store[slug];
    // PHP sends an empty object as [] : turn it back into a real object so results can be stored by lesson id.
    if (!s.done || Array.isArray(s.done)) s.done = {};
    if (!s.quiz || Array.isArray(s.quiz)) s.quiz = {};
    return s;
  }
  function courseBySlug(slug) { return (me.courses || []).filter(function (c) { return c.slug === slug; })[0] || null; }
  function lessonsOf(course) {
    var out = [];
    course.modules.forEach(function (m, mi) { m.resources.forEach(function (l) { out.push({ lesson: l, module: m, mi: mi }); }); });
    return out;
  }
  function totals(course) {
    var all = lessonsOf(course), st = pstate(course.slug), done = 0;
    all.forEach(function (x) { if (st.done[x.lesson.id]) done++; });
    return { done: done, total: all.length, pct: all.length ? Math.round(done / all.length * 100) : 0 };
  }
  function finalLocked(course, lesson) {
    if (lesson.kind !== 'final') return false;
    var st = pstate(course.slug);
    return lessonsOf(course).some(function (x) { return x.lesson.kind !== 'final' && !st.done[x.lesson.id]; });
  }
  function nextTodo(course) {
    var st = pstate(course.slug), all = lessonsOf(course);
    var last = st.last && all.filter(function (x) { return x.lesson.id === st.last; })[0];
    if (last && !st.done[last.lesson.id] && !finalLocked(course, last.lesson)) return last.lesson;
    for (var i = 0; i < all.length; i++) if (!st.done[all[i].lesson.id] && !finalLocked(course, all[i].lesson)) return all[i].lesson;
    return all.length ? all[0].lesson : null;
  }

  /* ------------------------------------------------------------------- save */
  function save(slug) {
    if (me.preview) return;
    clearTimeout(saveTimers[slug]);
    saveTimers[slug] = setTimeout(function () { flush(slug, false); }, 700);
  }
  function flush(slug, unloading) {
    if (me.preview) return;
    var course = courseBySlug(slug); if (!course) return;
    var st = pstate(slug);
    api('progress', { method: 'POST', keepalive: !!unloading, body: JSON.stringify({ course: slug, data: st, percent: totals(course).pct, seconds: Math.round(st.seconds || 0) }) }).catch(function () {});
  }
  window.addEventListener('pagehide', function () { Object.keys(saveTimers).forEach(function (s) { if (saveTimers[s]) flush(s, true); }); });

  // Study time: counts only while a lesson is open and the tab is visible.
  setInterval(function () {
    if (!me || me.preview || !route.slug || !route.lesson || document.visibilityState !== 'visible') return;
    var st = pstate(route.slug); st.seconds = (st.seconds || 0) + 5;
    if (st.seconds % 30 === 0) save(route.slug);
  }, 5000);

  /* ---------------------------------------------------------------- routing */
  function parseHash() {
    var parts = (location.hash || '').replace(/^#\/?/, '').split('/').map(function (p) { try { return decodeURIComponent(p); } catch (e) { return p; } });
    route = { slug: parts[0] || '', lesson: parts[1] || '' };
  }
  function go(slug, lesson) {
    var hash = '#/' + (slug ? encodeURIComponent(slug) : '') + (lesson ? '/' + encodeURIComponent(lesson) : '');
    if (location.hash === hash) render(); else location.hash = hash;
  }
  window.addEventListener('hashchange', function () { parseHash(); drawerOpen = false; render(); window.scrollTo(0, 0); });

  /* ------------------------------------------------------------------ toast */
  function toast(msg, kind) {
    var el = h('div', { class: 'cfd-toast cfd-toast-' + (kind || 'ok'), role: 'status', text: msg });
    document.body.appendChild(el);
    setTimeout(function () { el.classList.add('out'); }, 6000);
    setTimeout(function () { el.remove(); }, 6600);
  }

  /* ------------------------------------------------------------ shell pieces */
  function topbar() {
    var brand = cfg.logo ? h('img', { src: cfg.logo, alt: cfg.siteName, class: 'cfd-logo' }) : h('span', { class: 'cfd-brand-name', text: cfg.siteName });
    return h('header', { class: 'cfd-top' }, [
      h('button', { type: 'button', class: 'cfd-burger', 'aria-label': 'Open menu', onclick: function () { drawerOpen = !drawerOpen; render(); } }, [icon('menu', 22)]),
      h('a', { class: 'cfd-brand', href: cfg.homeUrl, 'aria-label': cfg.siteName }, [brand]),
      h('span', { class: 'cfd-spacer' }),
      h('a', { class: 'cfd-toplink', href: cfg.homeUrl }, [icon('home', 16), h('span', { text: 'Website' })]),
      h('span', { class: 'cfd-avatar', title: me.user.firstName, text: me.user.initials }),
      h('a', { class: 'cfd-toplink', href: cfg.logoutUrl }, [icon('logout', 16), h('span', { text: 'Sign out' })])
    ]);
  }
  function bar(pct, label) {
    return h('div', { class: 'cfd-bar', role: 'progressbar', 'aria-valuemin': 0, 'aria-valuemax': 100, 'aria-valuenow': pct, 'aria-label': label || 'Progress' }, [h('span', { style: 'width:' + pct + '%' })]);
  }
  function kindLabel(l) { return l.kind === 'final' ? 'Final exam' : l.kind === 'check' ? 'Knowledge check' : ''; }
  function lessonIcon(l) { return l.kind !== 'lesson' ? 'quiz' : l.type === 'video' ? 'play' : l.type === 'download' ? 'file' : 'doc'; }

  function sidebar() {
    var side = h('aside', { class: 'cfd-side' + (drawerOpen ? ' open' : ''), 'aria-label': 'Course navigation' });
    var course = route.slug ? courseBySlug(route.slug) : null;
    if (!course) {
      side.appendChild(h('p', { class: 'cfd-side-title', text: 'My courses' }));
      side.appendChild(h('a', { class: 'cfd-side-item' + (!route.slug ? ' active' : ''), href: '#/' }, [icon('home', 16), h('span', { text: 'Overview' })]));
      me.courses.forEach(function (c) {
        var t = totals(c);
        side.appendChild(h('a', { class: 'cfd-side-item', href: '#/' + encodeURIComponent(c.slug) }, [
          h('span', { class: 'cfd-side-main' }, [h('span', { text: c.shortTitle }), bar(t.pct, c.shortTitle)]),
          h('em', { text: t.pct + '%' })
        ]));
      });
      return side;
    }
    var t = totals(course), st = pstate(course.slug);
    side.appendChild(h('a', { class: 'cfd-side-back', href: '#/' }, [icon('back', 14), h('span', { text: 'All courses' })]));
    side.appendChild(h('a', { class: 'cfd-side-course', href: '#/' + encodeURIComponent(course.slug) }, [h('strong', { text: course.shortTitle }), bar(t.pct), h('small', { text: t.done + ' of ' + t.total + ' complete' })]));
    course.modules.forEach(function (m, i) {
      var box = h('div', { class: 'cfd-side-mod' }, [course.modules.length > 1 ? h('p', { class: 'cfd-side-modtitle', text: (i + 1) + '. ' + m.title }) : null]);
      m.resources.forEach(function (l) {
        var locked = finalLocked(course, l), done = !!st.done[l.id];
        box.appendChild(h('a', { class: 'cfd-side-lesson' + (route.lesson === l.id ? ' active' : '') + (done ? ' done' : '') + (locked ? ' locked' : ''), href: locked ? null : '#/' + encodeURIComponent(course.slug) + '/' + encodeURIComponent(l.id), 'aria-disabled': locked ? 'true' : null }, [
          h('span', { class: 'cfd-dot' }, [icon(locked ? 'lock' : done ? 'check' : lessonIcon(l), 12)]),
          h('span', { text: l.title })
        ]));
      });
      side.appendChild(box);
    });
    return side;
  }

  /* ------------------------------------------------------------------ views */
  function viewHome() {
    var wrap = h('div', { class: 'cfd-page' });
    wrap.appendChild(h('p', { class: 'cfd-eyebrow', text: 'My learning' }));
    wrap.appendChild(h('h1', { class: 'cfd-h1', text: 'Welcome back, ' + me.user.firstName }));
    if (me.preview) wrap.appendChild(h('p', { class: 'cfd-note', text: 'Preview mode: you are an administrator, so you can open every course. Your progress is not saved.' }));
    if (!me.courses.length) {
      wrap.appendChild(h('div', { class: 'cfd-empty' }, [h('h2', { text: 'No courses yet' }), h('p', { text: 'Once you enroll in a course it will appear here.' }), h('a', { class: 'cfd-btn', href: cfg.homeUrl, text: 'Browse courses' })]));
      return wrap;
    }
    var allDone = 0, allTotal = 0, secs = 0, resume = null;
    me.courses.forEach(function (c) { var t = totals(c); allDone += t.done; allTotal += t.total; secs += pstate(c.slug).seconds || 0; if (!resume && t.done > 0 && t.pct < 100) resume = c; });
    var mins = Math.round(secs / 60);
    wrap.appendChild(h('div', { class: 'cfd-stats' }, [
      h('div', null, [h('strong', { text: String(me.courses.length) }), h('span', { text: me.courses.length === 1 ? 'Course' : 'Courses' })]),
      h('div', null, [h('strong', { text: allDone + '/' + allTotal }), h('span', { text: 'Lessons completed' })]),
      h('div', null, [h('strong', { text: mins >= 60 ? (Math.floor(mins / 60) + 'h ' + (mins % 60) + 'm') : mins + 'm' }), h('span', { text: 'Time studied' })])
    ]));
    if (resume) {
      var rn = nextTodo(resume), rt = totals(resume);
      wrap.appendChild(h('div', { class: 'cfd-resume' }, [
        resume.image ? h('img', { src: resume.image, alt: '' }) : null,
        h('div', { class: 'cfd-resume-t' }, [h('p', { class: 'cfd-eyebrow', text: 'Pick up where you left off' }), h('h2', { text: resume.title }), rn ? h('p', { class: 'cfd-muted', text: 'Next: ' + rn.title }) : null, bar(rt.pct, resume.title)]),
        rn ? h('a', { class: 'cfd-btn', href: '#/' + encodeURIComponent(resume.slug) + '/' + encodeURIComponent(rn.id), text: 'Continue' }) : null
      ]));
    }
    wrap.appendChild(h('h2', { class: 'cfd-h2', text: 'My courses' }));
    var grid = h('div', { class: 'cfd-cards' });
    me.courses.forEach(function (c) {
      var t = totals(c), next = nextTodo(c);
      var cta = t.pct === 100 ? 'Review course' : t.done ? 'Continue' : 'Start course';
      grid.appendChild(h('article', { class: 'cfd-card' }, [
        c.image ? h('img', { src: c.image, alt: '', loading: 'lazy' }) : h('div', { class: 'cfd-card-ph' }),
        h('div', { class: 'cfd-card-body' }, [
          h('h2', { text: c.title }),
          h('p', { class: 'cfd-muted', text: c.instructor }),
          bar(t.pct, c.title),
          h('p', { class: 'cfd-small', text: t.done + ' of ' + t.total + ' lessons · ' + t.pct + '%' }),
          h('a', { class: 'cfd-btn', href: '#/' + encodeURIComponent(c.slug) + (next && t.pct < 100 ? '/' + encodeURIComponent(next.id) : '') , text: cta })
        ])
      ]));
    });
    wrap.appendChild(grid);
    return wrap;
  }

  function viewCourse(course) {
    var t = totals(course), st = pstate(course.slug), next = nextTodo(course);
    var wrap = h('div', { class: 'cfd-page' });
    wrap.appendChild(h('a', { class: 'cfd-crumb', href: '#/' }, [icon('back', 14), h('span', { text: 'All courses' })]));
    wrap.appendChild(h('div', { class: 'cfd-hero' }, [
      course.image ? h('img', { src: course.image, alt: '' }) : null,
      h('div', null, [
        h('p', { class: 'cfd-eyebrow', text: course.instructor }),
        h('h1', { class: 'cfd-h1', text: course.title }),
        course.description ? h('p', { class: 'cfd-lead', text: course.description }) : null,
        bar(t.pct, course.title),
        h('p', { class: 'cfd-small', text: t.done + ' of ' + t.total + ' lessons complete · ' + t.pct + '%' }),
        next ? h('a', { class: 'cfd-btn', href: '#/' + encodeURIComponent(course.slug) + '/' + encodeURIComponent(next.id), text: t.pct === 100 ? 'Review course' : t.done ? 'Continue learning' : 'Start course' }) : null
      ])
    ]));
    if (t.pct === 100 && t.total) wrap.appendChild(h('div', { class: 'cfd-banner' }, [icon('award', 22), h('span', { text: 'Course complete. Well done! Share your experience with a review.' })]));
    course.modules.forEach(function (m, i) {
      var multi = course.modules.length > 1;
      var box = h('section', { class: 'cfd-module' }, [multi ? h('h2', { text: (i + 1) + '. ' + m.title }) : h('h2', { text: 'Lessons' }), multi && m.description ? h('p', { class: 'cfd-muted', text: m.description }) : null]);
      var list = h('ul', { class: 'cfd-lessons' });
      m.resources.forEach(function (l) {
        var locked = finalLocked(course, l), done = !!st.done[l.id];
        var row = h('a', { class: 'cfd-lesson' + (done ? ' done' : '') + (locked ? ' locked' : ''), href: locked ? null : '#/' + encodeURIComponent(course.slug) + '/' + encodeURIComponent(l.id), 'aria-disabled': locked ? 'true' : null }, [
          h('span', { class: 'cfd-dot' }, [icon(locked ? 'lock' : done ? 'check' : lessonIcon(l), 14)]),
          h('span', { class: 'cfd-lesson-t' }, [h('strong', { text: l.title }), kindLabel(l) ? h('em', { text: kindLabel(l) }) : null]),
          h('span', { class: 'cfd-small', text: locked ? 'Finish all lessons first' : (l.meta || (l.minutes ? l.minutes + ' min' : '')) })
        ]);
        list.appendChild(h('li', null, [row]));
      });
      box.appendChild(list); wrap.appendChild(box);
    });
    return wrap;
  }

  function videoBlock(l) {
    var v = l.video;
    if (!v || !v.src) return h('div', { class: 'cfd-soon video' }, [icon('play', 28), h('p', { text: 'The video for this lesson is coming soon.' })]);
    if (v.kind === 'iframe') return h('div', { class: 'cfd-video' }, [h('iframe', { src: v.src, title: l.title, allow: 'accelerometer; autoplay; encrypted-media; picture-in-picture; fullscreen', allowfullscreen: true, referrerpolicy: 'strict-origin-when-cross-origin', loading: 'lazy' })]);
    return h('div', { class: 'cfd-video' }, [h('video', { src: v.src, controls: true, controlslist: l.allowDownload ? null : 'nodownload', preload: 'metadata' })]);
  }
  function fileBlock(l) {
    if (!l.fileUrl) {
      return (l.type === 'pdf' || l.type === 'download') ? h('div', { class: 'cfd-soon' }, [icon('file', 28), h('p', { text: 'The file for this lesson is coming soon.' })]) : null;
    }
    var open = h('a', { class: 'cfd-btn' + (l.type === 'pdf' ? ' ghost' : ''), href: l.fileUrl, target: '_blank', rel: 'noopener', download: l.allowDownload ? '' : null, text: l.allowDownload ? 'Download file' : 'Open file' });
    if (l.type === 'pdf') return h('div', null, [h('div', { class: 'cfd-pdf' }, [h('iframe', { src: l.fileUrl, title: l.title })]), h('p', { class: 'cfd-filebar' }, [open])]);
    return h('div', { class: 'cfd-file' }, [icon('file', 26), h('div', null, [h('strong', { text: l.title }), h('small', { text: 'Resource file' })]), open]);
  }
  function sectionsBlock(l) {
    return (l.sections || []).map(function (s) {
      return h('section', { class: 'cfd-sec' }, [
        h('h3', { text: s.title }),
        (s.paragraphs || []).map(function (p) { return h('p', { text: p }); }),
        (s.points || []).length ? h('ul', null, s.points.map(function (p) { return h('li', { text: p }); })) : null
      ].reduce(function (a, x) { return a.concat(x); }, []));
    });
  }

  function quizBlock(course, l, rerender) {
    var st = pstate(course.slug), saved = st.quiz[l.id];
    var box = h('section', { class: 'cfd-quiz' }, [h('h3', { text: l.kind === 'final' ? 'Final exam' : 'Knowledge check' }), h('p', { class: 'cfd-muted', text: 'Score ' + cfg.passMark + '% or more to complete this lesson. You can retake it as many times as you like.' })]);
    var form = h('form', { novalidate: true });
    var picks = {};
    l.quiz.forEach(function (q, qi) {
      var fs = h('fieldset', { class: 'cfd-q' }, [h('legend', { text: (qi + 1) + '. ' + q.question })]);
      q.answers.forEach(function (a, ai) {
        var id = 'q' + qi + 'a' + ai;
        fs.appendChild(h('label', { class: 'cfd-ans', for: id }, [h('input', { type: 'radio', name: 'q' + qi, id: id, value: ai, onchange: function () { picks[qi] = ai; } }), h('span', { text: a })]));
      });
      fs.appendChild(h('p', { class: 'cfd-fb', hidden: true }));
      form.appendChild(fs);
    });
    var result = h('p', { class: 'cfd-result', role: 'status' });
    if (saved) { result.textContent = 'Last result: ' + saved.score + ' of ' + saved.total + (saved.passed ? ' (passed)' : ' (not passed yet)'); result.className = 'cfd-result ' + (saved.passed ? 'ok' : 'bad'); }
    form.appendChild(result);
    form.appendChild(h('button', { type: 'submit', class: 'cfd-btn', text: saved ? 'Retake and submit' : 'Submit answers' }));
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      if (Object.keys(picks).length < l.quiz.length) { result.textContent = 'Please answer every question.'; result.className = 'cfd-result bad'; return; }
      var score = 0;
      form.querySelectorAll('.cfd-q').forEach(function (fs, qi) {
        var ok = picks[qi] === l.quiz[qi].correct; if (ok) score++;
        var fb = fs.querySelector('.cfd-fb'); fb.hidden = false; fb.className = 'cfd-fb ' + (ok ? 'ok' : 'bad');
        fb.textContent = ok ? 'Correct.' : 'Not quite. Correct answer: ' + l.quiz[qi].answers[l.quiz[qi].correct];
      });
      var passed = Math.round(score / l.quiz.length * 100) >= cfg.passMark;
      st.quiz[l.id] = { score: score, total: l.quiz.length, passed: passed };
      if (passed) st.done[l.id] = 1;
      result.textContent = 'You scored ' + score + ' of ' + l.quiz.length + (passed ? '. Passed!' : '. Review the lesson and try again.');
      result.className = 'cfd-result ' + (passed ? 'ok' : 'bad');
      save(course.slug);
      if (passed) setTimeout(rerender, 1400);
    });
    box.appendChild(form);
    return box;
  }

  function viewLesson(course, item) {
    var l = item.lesson, st = pstate(course.slug), all = lessonsOf(course);
    var idx = -1; all.forEach(function (x, i) { if (x.lesson.id === l.id) idx = i; });
    var prev = idx > 0 ? all[idx - 1] : null, nxt = idx >= 0 ? all[idx + 1] : null;
    st.last = l.id; save(course.slug);
    var wrap = h('div', { class: 'cfd-page cfd-lessonpage' });
    wrap.appendChild(h('a', { class: 'cfd-crumb', href: '#/' + encodeURIComponent(course.slug) }, [icon('back', 14), h('span', { text: course.shortTitle })]));
    wrap.appendChild(h('p', { class: 'cfd-eyebrow', text: 'Lesson ' + (idx + 1) + ' of ' + all.length }));
    wrap.appendChild(h('h1', { class: 'cfd-h1', text: l.title }));
    if (kindLabel(l)) wrap.appendChild(h('span', { class: 'cfd-pill', text: kindLabel(l) }));
    if (l.type === 'video') wrap.appendChild(videoBlock(l));
    var f = (l.type === 'pdf' || l.type === 'download' || l.fileUrl) ? fileBlock(l) : null; if (f) wrap.appendChild(f);
    sectionsBlock(l).forEach(function (s) { wrap.appendChild(s); });
    var hasQuiz = l.quiz && l.quiz.length;
    var empty = l.type === 'document' && !(l.sections || []).length && !hasQuiz && !l.fileUrl;
    if (empty) wrap.appendChild(h('div', { class: 'cfd-soon' }, [icon('doc', 28), h('p', { text: 'The content for this lesson is coming soon.' })]));
    if (hasQuiz) wrap.appendChild(quizBlock(course, l, render));
    var foot = h('div', { class: 'cfd-lessonfoot' });
    var prevLink = prev ? h('a', { class: 'cfd-btn ghost', href: '#/' + encodeURIComponent(course.slug) + '/' + encodeURIComponent(prev.lesson.id) }, [icon('back', 14), h('span', { text: 'Previous' })]) : h('span');
    var middle;
    if (!hasQuiz) {
      var done = !!st.done[l.id];
      middle = h('button', { type: 'button', class: 'cfd-btn' + (done ? ' done' : ''), onclick: function () {
        if (st.done[l.id]) delete st.done[l.id]; else st.done[l.id] = 1;
        save(course.slug);
        if (st.done[l.id] && nxt && !finalLocked(course, nxt.lesson)) go(course.slug, nxt.lesson.id); else render();
      } }, [icon('check', 16), h('span', { text: done ? 'Completed (undo)' : 'Mark as complete' })]);
    } else middle = st.done[l.id] ? h('span', { class: 'cfd-pill ok', text: 'Completed' }) : h('span');
    var nextLink;
    if (nxt) {
      var lock = finalLocked(course, nxt.lesson);
      nextLink = h('a', { class: 'cfd-btn ghost' + (lock ? ' disabled' : ''), href: lock ? null : '#/' + encodeURIComponent(course.slug) + '/' + encodeURIComponent(nxt.lesson.id), 'aria-disabled': lock ? 'true' : null, title: lock ? 'Finish all other lessons to unlock the final exam' : null }, [h('span', { text: 'Next' }), icon('next', 14)]);
    } else nextLink = h('a', { class: 'cfd-btn ghost', href: '#/' + encodeURIComponent(course.slug) }, [h('span', { text: 'Course overview' })]);
    foot.appendChild(prevLink); foot.appendChild(middle); foot.appendChild(nextLink);
    wrap.appendChild(foot);
    return wrap;
  }

  function viewSignIn() {
    clear(app);
    app.appendChild(h('div', { class: 'cfd-gate' }, [h('div', { class: 'cfd-gatecard' }, [
      cfg.logo ? h('img', { src: cfg.logo, alt: cfg.siteName, class: 'cfd-logo' }) : h('span', { class: 'cfd-brand-name', text: cfg.siteName }),
      h('h1', { text: 'Sign in to your dashboard' }), h('p', { class: 'cfd-muted', text: 'Open your courses, pick up where you left off and track your progress.' }),
      h('a', { class: 'cfd-btn', href: cfg.loginUrl, text: 'Sign in' }),
      h('a', { class: 'cfd-link', href: cfg.lostPasswordUrl, text: 'Forgot your password?' }),
      h('a', { class: 'cfd-link', href: cfg.coursePlatformUrl, text: 'New student? Explore courses and enroll' })
    ])]));
  }

  /* ----------------------------------------------------------------- render */
  function render() {
    if (!me) return;
    var course = route.slug ? courseBySlug(route.slug) : null;
    var main = h('main', { class: 'cfd-main', id: 'cfd-main' });
    if (route.slug && !course) {
      main.appendChild(h('div', { class: 'cfd-page' }, [h('div', { class: 'cfd-empty' }, [h('h2', { text: 'Course not available' }), h('p', { text: 'You do not have access to this course on this account.' }), h('a', { class: 'cfd-btn', href: '#/', text: 'Back to my courses' })])]));
    } else if (course && route.lesson) {
      var item = lessonsOf(course).filter(function (x) { return x.lesson.id === route.lesson; })[0];
      if (!item || finalLocked(course, item.lesson)) { go(course.slug, ''); return; }
      main.appendChild(viewLesson(course, item));
    } else if (course) main.appendChild(viewCourse(course));
    else main.appendChild(viewHome());
    clear(app);
    app.appendChild(topbar());
    app.appendChild(h('div', { class: 'cfd-layout' }, [sidebar(), main, drawerOpen ? h('div', { class: 'cfd-scrim', onclick: function () { drawerOpen = false; render(); } }) : null]));
  }

  /* ------------------------------------------------------------------- boot */
  if (!cfg.loggedIn) { viewSignIn(); return; }
  app.appendChild(h('p', { class: 'cfd-loading', text: 'Loading your courses…' }));
  api('me').then(function (data) {
    me = data;
    Object.keys(data.progress || {}).forEach(function (slug) { store[slug] = data.progress[slug]; });
    parseHash(); render();
    try {
      var params = new URLSearchParams(location.search), n = params.get('carefirst_notice');
      if (n === 'paid') toast('Payment received. Welcome aboard!');
      if (n === 'demo') toast('You are enrolled (demo mode, no payment taken).');
      if (n) { params.delete('carefirst_notice'); var qs = params.toString(); history.replaceState(null, '', location.pathname + (qs ? '?' + qs : '') + location.hash); }
    } catch (e) { /* ignore */ }
  }).catch(function () {
    clear(app);
    app.appendChild(h('div', { class: 'cfd-gate' }, [h('div', { class: 'cfd-gatecard' }, [h('h1', { text: 'We could not load your courses' }), h('p', { class: 'cfd-muted', text: 'Please refresh the page. If it keeps happening, sign out and sign in again.' }), h('a', { class: 'cfd-btn', href: cfg.logoutUrl, text: 'Sign out' })])]));
  });
})();
