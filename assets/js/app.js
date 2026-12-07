/* ==========================================================================
   Denson Construction Services — WordPress Theme Interactions
   Vanilla JS, zero dependencies. Progressive enhancement throughout.
   ========================================================================== */
(() => {
  "use strict";

  const CFG = window.DCS_CONFIG || {};
  const BOOKING_URL =
    CFG.bookingUrl ||
    "https://square.site/book/DFAZTTCA293FX/denson-construction-services-llc-detroit-mi";
  const COACHING_URL =
    CFG.coachingUrl ||
    "https://book.squareup.com/appointments/5da9f40b-98df-4eeb-9ae6-728fe8abad6c/location/DFAZTTCA293FX/services/TIIUCQWVITFM2TG46IZ62XVP";
  const CAPABILITY_PDF =
    CFG.capabilityPdfUrl || "assets/files/denson-capability-statement.pdf";
  const PHONE_DISPLAY = CFG.phoneDisplay || "(313) 288-8051";
  const PHONE_HREF = CFG.phoneHref || "tel:+13132888051";
  const EMAIL_INFO = CFG.emailInfo || "info@dcsllc.pro";
  const EMAIL_ESTIMATES = CFG.emailEstimates || "estimates@dcsllc.pro";

  const QUOTE_ENDPOINT =
    window.DCS_QUOTE_ENDPOINT !== undefined
      ? window.DCS_QUOTE_ENDPOINT
      : CFG.quoteEndpoint || null;
  const IS_EXTERNAL_QUOTE =
    window.DCS_QUOTE_ENDPOINT !== undefined ? true : Boolean(CFG.isExternalQuote);
  const WAITLIST_ENDPOINT = CFG.waitlistEndpoint || null;
  const NONCE_ENDPOINT = CFG.nonceEndpoint || null;
  let formNonce = CFG.formNonce || "";

  const SERVICES = CFG.services || {};
  const BIO = CFG.bio || {};

  /* ---------------- Utilities ---------------- */
  const $ = (sel, ctx = document) => ctx.querySelector(sel);
  const $$ = (sel, ctx = document) => [...ctx.querySelectorAll(sel)];
  const motionPreference = window.matchMedia("(prefers-reduced-motion: reduce)");
  let reduceMotion = motionPreference.matches;
  const isMotionStopped = () =>
    reduceMotion || document.documentElement.classList.contains("a11y-stop-motion");

  const escapeHtml = (str) =>
    String(str ?? "").replace(/[&<>"']/g, (ch) => ({
      "&": "&amp;",
      "<": "&lt;",
      ">": "&gt;",
      '"': "&quot;",
      "'": "&#39;"
    })[ch]);

  const focusableSelector =
    'a[href], button:not([disabled]), input:not([disabled]):not([type="hidden"]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])';

  let lastFocused = null;

  function lockBody(lock) {
    const anyOpen = $(".modal.is-open") || $(".mobile-menu.is-open");
    document.body.classList.toggle("is-locked", lock || Boolean(anyOpen));
  }

  function trapFocus(e, container) {
    if (e.key !== "Tab") return;
    const items = $$(focusableSelector, container).filter(
      (el) => el.offsetParent !== null || el === document.activeElement
    );
    if (!items.length) return;
    const first = items[0];
    const last = items[items.length - 1];
    if (e.shiftKey && document.activeElement === first) {
      e.preventDefault();
      last.focus();
    } else if (!e.shiftKey && document.activeElement === last) {
      e.preventDefault();
      first.focus();
    }
  }

  async function refreshNonce() {
    if (!NONCE_ENDPOINT) return null;
    try {
      const res = await fetch(NONCE_ENDPOINT, {
        method: "GET",
        cache: "no-store",
        headers: { Accept: "application/json" }
      });
      if (!res.ok) return null;
      const json = await res.json();
      if (json && json.nonce) {
        formNonce = json.nonce;
        return formNonce;
      }
    } catch (_) {
      return null;
    }
    return null;
  }

  /* ---------------- Sticky header, scroll progress, mobile bar & scrollspy ---------------- */
  const header = $("#siteHeader");
  const scrollProgress = $("#scrollProgress");
  const mobileBar = $("#mobileBar");
  if (mobileBar) document.body.classList.add("has-mobile-bar");

  let scrollTicking = false;
  const updateScrollUI = () => {
    scrollTicking = false;
    const y = window.scrollY || 0;
    if (header) {
      header.classList.toggle("is-scrolled", y > 12);
      if (y < 450 && CFG.isFrontPage) {
        $$(".nav__links a.is-active").forEach((l) => l.classList.remove("is-active"));
      }
    }
    if (scrollProgress) {
      const maxScroll = Math.max(
        1,
        document.documentElement.scrollHeight - window.innerHeight
      );
      const ratio = Math.min(1, Math.max(0, y / maxScroll));
      scrollProgress.style.transform = `scaleX(${ratio.toFixed(4)})`;
    }
    if (mobileBar) {
      mobileBar.classList.toggle("is-visible", y > 360);
    }
  };
  const onScroll = () => {
    if (!scrollTicking) {
      scrollTicking = true;
      window.requestAnimationFrame(updateScrollUI);
    }
  };
  window.addEventListener("scroll", onScroll, { passive: true });
  window.addEventListener("resize", onScroll, { passive: true });
  updateScrollUI();

  const navLinks = $$(".nav__links a");
  const spyMap = new Map();
  navLinks.forEach((link) => {
    const href = link.getAttribute("href") || "";
    if (!href.startsWith("#")) return;
    const target = $(href);
    if (target) spyMap.set(target, link);
  });
  if ("IntersectionObserver" in window && spyMap.size) {
    const spy = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            navLinks.forEach((l) => l.classList.remove("is-active"));
            const link = spyMap.get(entry.target);
            if (link) link.classList.add("is-active");
          }
        });
      },
      { rootMargin: "-25% 0px -60% 0px" }
    );
    spyMap.forEach((_, section) => spy.observe(section));
  }

  /* ---------------- Scroll reveal ---------------- */
  const revealEls = $$(".reveal");
  if (revealEls.length) {
    if (reduceMotion || !("IntersectionObserver" in window)) {
      revealEls.forEach((el) => el.classList.add("is-visible"));
    } else {
      const ro = new IntersectionObserver(
        (entries, obs) => {
          entries.forEach((entry) => {
            if (entry.isIntersecting) {
              entry.target.classList.add("is-visible");
              obs.unobserve(entry.target);
            }
          });
        },
        { threshold: 0.08, rootMargin: "0px 0px -30px 0px" }
      );
      revealEls.forEach((el) => ro.observe(el));
    }
  }

  /* ---------------- Mobile menu ---------------- */
  const mobileMenu = $("#mobileMenu");
  const menuOpenBtn = $("#menuOpen");
  const menuCloseBtn = $("#menuClose");

  function openMenu() {
    if (!mobileMenu || !menuOpenBtn || !menuCloseBtn) return;
    lastFocused = document.activeElement;
    mobileMenu.classList.add("is-open");
    mobileMenu.setAttribute("aria-hidden", "false");
    menuOpenBtn.setAttribute("aria-expanded", "true");
    lockBody(true);
    menuCloseBtn.focus();
  }
  function closeMenu(restore = true) {
    if (!mobileMenu || !menuOpenBtn) return;
    mobileMenu.classList.remove("is-open");
    mobileMenu.setAttribute("aria-hidden", "true");
    menuOpenBtn.setAttribute("aria-expanded", "false");
    lockBody(false);
    if (restore && lastFocused) lastFocused.focus();
  }
  if (menuOpenBtn && menuCloseBtn && mobileMenu) {
    menuOpenBtn.addEventListener("click", openMenu);
    menuCloseBtn.addEventListener("click", () => closeMenu());
    $$("[data-close-menu]", mobileMenu).forEach((el) =>
      el.addEventListener("click", () => closeMenu())
    );
    $$(".mobile-menu__links a", mobileMenu).forEach((a) =>
      a.addEventListener("click", () => closeMenu(false))
    );
  }

  /* ---------------- Generic modal helpers ---------------- */
  function openModal(modal) {
    if (!modal) return;
    lastFocused = document.activeElement;
    modal.classList.add("is-open");
    modal.setAttribute("aria-hidden", "false");
    lockBody(true);
    const closeBtn = $(".modal__close", modal);
    if (closeBtn) closeBtn.focus({ preventScroll: true });
  }
  function closeModal(modal, restore = true) {
    if (!modal) return;
    modal.classList.remove("is-open");
    modal.setAttribute("aria-hidden", "true");
    if (modal.id === "videoModal") {
      const frame = $("#videoModalFrame");
      if (frame) frame.innerHTML = "";
    }
    lockBody(false);
    if (restore && lastFocused && document.contains(lastFocused)) {
      lastFocused.focus({ preventScroll: true });
    }
  }
  $$("[data-close-modal]").forEach((el) => {
    el.addEventListener("click", () => {
      const modal = el.closest(".modal");
      if (modal) closeModal(modal, el.tagName !== "A");
    });
  });

  document.addEventListener("keydown", (e) => {
    const openVideoEl = $("#videoModal.is-open");
    const openGalleryEl = $("#galleryModal.is-open");
    const openContentEl = $("#contentModal.is-open");
    const activeLayer =
      openVideoEl || openContentEl || openGalleryEl || $(".mobile-menu.is-open");
    if (!activeLayer) {
      const a11yPanel = $("#a11yPanel");
      const a11yToggle = $("#a11yToggle");
      if (e.key === "Escape" && a11yPanel && !a11yPanel.hidden) {
        a11yPanel.hidden = true;
        if (a11yToggle) {
          a11yToggle.setAttribute("aria-expanded", "false");
          a11yToggle.focus();
        }
      }
      return;
    }

    if (e.key === "Escape") {
      e.preventDefault();
      if (openVideoEl || openContentEl || openGalleryEl) closeModal(activeLayer);
      else closeMenu();
      return;
    }
    if (openGalleryEl && !openContentEl && !openVideoEl) {
      if (e.key === "ArrowRight") {
        e.preventDefault();
        stepGallery(1);
      } else if (e.key === "ArrowLeft") {
        e.preventDefault();
        stepGallery(-1);
      }
    }
    const panel = $(".mobile-menu__panel", activeLayer) || $(".modal__dialog", activeLayer);
    if (panel) trapFocus(e, panel);
  });

  /* ---------------- Project gallery modal ---------------- */
  const galleryModal = $("#galleryModal");
  const galleryImg = $("#galleryImg");
  const galleryBadge = $("#galleryBadge");
  const galleryThumbs = $("#galleryThumbs");
  const galleryFilters = $("#galleryFilters");
  const galleryCounter = $("#galleryCounter");
  const galleryTitle = $("#galleryTitle");
  const galleryMeta = $("#galleryMeta");
  const galleryDesc = $("#galleryDesc");
  const galleryCta = $("#galleryCta");

  let galleryState = { project: null, filter: "All", list: [], index: 0 };

  function renderGalleryPhoto() {
    const { list, index } = galleryState;
    if (!list.length || !galleryImg) return;
    const item = list[index];
    if (!isMotionStopped()) {
      galleryImg.classList.add("is-fading");
      window.setTimeout(() => galleryImg.classList.remove("is-fading"), 160);
    }
    galleryImg.src = item.src;
    galleryImg.alt = `${galleryState.project.title} — ${item.stage} photo ${index + 1}`;
    if (galleryBadge) galleryBadge.textContent = item.stage;
    if (galleryCounter) {
      galleryCounter.textContent = `Photo ${index + 1} of ${list.length}${galleryState.filter !== "All" ? ` · ${galleryState.filter}` : ""}`;
    }

    $$(".gallery__thumb", galleryThumbs).forEach((btn, i) => {
      const active = i === index;
      btn.classList.toggle("is-active", active);
      btn.setAttribute("aria-current", active ? "true" : "false");
      if (active) {
        btn.scrollIntoView({
          behavior: reduceMotion ? "auto" : "smooth",
          block: "nearest",
          inline: "center"
        });
      }
    });
  }

  function renderGalleryThumbs() {
    if (!galleryThumbs) return;
    galleryThumbs.innerHTML = "";
    galleryState.list.forEach((item, i) => {
      const btn = document.createElement("button");
      btn.type = "button";
      btn.className = "gallery__thumb";
      btn.setAttribute("aria-label", `${item.stage} photo ${i + 1}`);
      const img = document.createElement("img");
      img.src = item.src;
      img.alt = "";
      img.loading = "lazy";
      btn.appendChild(img);
      btn.addEventListener("click", () => {
        galleryState.index = i;
        renderGalleryPhoto();
      });
      galleryThumbs.appendChild(btn);
    });
    renderGalleryPhoto();
  }

  function applyGalleryFilter(stage, initialIndex = 0) {
    const all = galleryState.project.images || [];
    galleryState.filter = stage;
    galleryState.list = stage === "All" ? all : all.filter((im) => im.stage === stage);
    galleryState.index = Math.min(Math.max(0, initialIndex), Math.max(0, galleryState.list.length - 1));
    $$(".gallery__filter", galleryFilters).forEach((b) => {
      const active = b.dataset.stage === stage;
      b.classList.toggle("is-active", active);
      b.setAttribute("aria-pressed", String(active));
    });
    renderGalleryThumbs();
  }

  function openGallery(key, startIndex = 0) {
    const project = (window.DCS_PROJECTS || {})[key];
    if (!project || !galleryModal) return;
    galleryState.project = project;
    galleryTitle.textContent = project.title;
    galleryMeta.textContent = `${project.type} / ${project.location}`;
    galleryDesc.textContent = project.desc || "";

    const imgs = project.images || [];
    const stages = ["All", ...new Set(imgs.map((im) => im.stage))];
    galleryFilters.innerHTML = "";
    stages.forEach((stage) => {
      const b = document.createElement("button");
      b.type = "button";
      b.className = "gallery__filter";
      b.dataset.stage = stage;
      b.textContent =
        stage === "All"
          ? `All (${imgs.length})`
          : `${stage} (${imgs.filter((im) => im.stage === stage).length})`;
      b.addEventListener("click", () => applyGalleryFilter(stage, 0));
      galleryFilters.appendChild(b);
    });

    const typeMap = {
      "Full rehab": "Renovation or rehab",
      "Bathroom remodel": "Renovation or rehab",
      "New construction": "New construction"
    };
    if (galleryCta) {
      galleryCta.dataset.projectType = project.formType || typeMap[project.type] || "";
    }

    applyGalleryFilter("All", startIndex);
    openModal(galleryModal);
  }

  function stepGallery(delta) {
    const len = galleryState.list.length;
    if (!len) return;
    galleryState.index = (galleryState.index + delta + len) % len;
    renderGalleryPhoto();
  }

  const prevBtn = $("#galleryPrev");
  const nextBtn = $("#galleryNext");
  if (prevBtn) prevBtn.addEventListener("click", () => stepGallery(-1));
  if (nextBtn) nextBtn.addEventListener("click", () => stepGallery(1));

  /* Touch swipe navigation inside project gallery lightbox */
  const galleryStageEl = $(".gallery__stage");
  if (galleryStageEl) {
    let swipeStartX = 0;
    let swipeStartY = 0;
    galleryStageEl.addEventListener(
      "touchstart",
      (e) => {
        if (e.touches.length !== 1) return;
        swipeStartX = e.touches[0].clientX;
        swipeStartY = e.touches[0].clientY;
      },
      { passive: true }
    );
    galleryStageEl.addEventListener(
      "touchend",
      (e) => {
        if (!e.changedTouches.length) return;
        const dx = e.changedTouches[0].clientX - swipeStartX;
        const dy = e.changedTouches[0].clientY - swipeStartY;
        if (Math.abs(dx) > 42 && Math.abs(dx) > Math.abs(dy) * 1.2) {
          stepGallery(dx < 0 ? 1 : -1);
        }
      },
      { passive: true }
    );
  }

  $$("[data-gallery]").forEach((el) =>
    el.addEventListener("click", (e) => {
      if (e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
      if (!(window.DCS_PROJECTS || {})[el.dataset.gallery] || !galleryModal) return;
      e.preventDefault();
      const idx = el.dataset.galleryIndex ? parseInt(el.dataset.galleryIndex, 10) || 0 : 0;
      openGallery(el.dataset.gallery, idx);
    })
  );

  /* Single Project page inline filter pills */
  const pageFilterWrap = $("[data-page-gallery-filters]");
  const pageGrid = $("[data-page-gallery-grid]");
  if (pageFilterWrap && pageGrid) {
    const filterBtns = $$(".gallery__filter", pageFilterWrap);
    const tiles = $$(".project-photo-tile", pageGrid);
    filterBtns.forEach((btn) => {
      btn.addEventListener("click", () => {
        const stage = btn.dataset.stage;
        filterBtns.forEach((b) => {
          const active = b === btn;
          b.classList.toggle("is-active", active);
          b.setAttribute("aria-pressed", String(active));
        });
        tiles.forEach((tile) => {
          tile.hidden = stage !== "All" && tile.dataset.stage !== stage;
        });
      });
    });
  }

  /* ---------------- Content modal: services, bio, waitlist ---------------- */
  const contentModal = $("#contentModal");
  const contentBody = $("#contentModalBody");

  function setProjectType(value) {
    if (!value) return;
    const select = $("#q-type");
    if (!select) return;
    const match = [...select.options].find((o) => o.value === value || o.text === value);
    if (match) select.value = match.value || match.text;
  }

  function openService(key) {
    const svc = SERVICES[key];
    if (!svc || !contentBody) return;
    const mediaHtml = svc.img
      ? `<div class="content-modal__media"><img src="${escapeHtml(svc.img)}" alt="${escapeHtml(svc.alt)}"></div>`
      : "";
    contentBody.innerHTML = `
      ${mediaHtml}
      <div class="content-modal__body">
        <p class="eyebrow">${escapeHtml(svc.num)}</p>
        <h3 id="contentModalTitle">${escapeHtml(svc.title)}</h3>
        ${(svc.desc || []).map((p) => `<p>${escapeHtml(p)}</p>`).join("")}
        <div class="content-modal__actions">
          <a class="btn btn--primary" href="${escapeHtml(BOOKING_URL)}" target="_blank" rel="noopener">
            Schedule an estimate <span class="arrow" aria-hidden="true">&#8599;</span>
          </a>
          <button class="btn btn--light" type="button" data-send-plans="${escapeHtml(svc.formType)}">
            Send plans for review <span class="arrow" aria-hidden="true">&#8599;</span>
          </button>
        </div>
      </div>`;
    openModal(contentModal);
  }

  $$("[data-service]").forEach((el) =>
    el.addEventListener("click", (e) => {
      if (e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
      if (!SERVICES[el.dataset.service] || !contentBody || !contentModal) return;
      e.preventDefault();
      openService(el.dataset.service);
    })
  );
  $$("[data-open-service]").forEach((el) =>
    el.addEventListener("click", (e) => {
      const key = el.dataset.openService;
      if (SERVICES[key]) {
        e.preventDefault();
        openService(key);
      }
    })
  );

  function openBio() {
    if (!contentBody) return;
    const contactHref = $("#contact") ? "#contact" : CFG.contactUrl || "/#contact";
    contentBody.innerHTML = `
      <div class="content-modal__body">
        <p class="eyebrow">${escapeHtml(BIO.eyebrow || "About the founder")}</p>
        <h3 id="contentModalTitle">${escapeHtml(BIO.name || "Asia Denson")}</h3>
        <p class="eyebrow">${escapeHtml(BIO.role || "Founder · Engineer · The Lady Contractor")}</p>
        ${BIO.quote ? `<blockquote class="founder__quote">&ldquo;${escapeHtml(BIO.quote)}&rdquo;</blockquote>` : ""}
        <p>${escapeHtml(BIO.intro || "")}</p>
        ${BIO.edTitle ? `<h4>${escapeHtml(BIO.edTitle)}</h4>` : ""}
        ${BIO.edBody ? `<p>${escapeHtml(BIO.edBody)}</p>` : ""}
        ${BIO.beyondTitle ? `<h4>${escapeHtml(BIO.beyondTitle)}</h4>` : ""}
        ${BIO.beyondP1 ? `<p>${escapeHtml(BIO.beyondP1)}</p>` : ""}
        ${BIO.beyondP2 ? `<p>${escapeHtml(BIO.beyondP2)}</p>` : ""}
        <div class="content-modal__actions">
          <a class="btn btn--primary" href="${escapeHtml(contactHref)}" data-close-modal>
            Work with Asia&rsquo;s team <span class="arrow" aria-hidden="true">&#8599;</span>
          </a>
          <a class="btn btn--light" href="${escapeHtml(CAPABILITY_PDF)}" target="_blank" rel="noopener">
            Capability statement <span class="arrow" aria-hidden="true">&darr;</span>
          </a>
        </div>
      </div>`;
    openModal(contentModal);
  }
  const openBioBtn = $("#openBio");
  if (openBioBtn) openBioBtn.addEventListener("click", openBio);

  function fallbackWaitlistMailto(form, topic, name, email) {
    const subject = `Waitlist: ${topic}`;
    const body = `Hi Asia's team,\n\nPlease add me to the early-access list for ${topic}.\n\nName: ${name}\nEmail: ${email}\n\nThank you!`;
    location.href =
      `mailto:${encodeURIComponent(EMAIL_INFO)}?subject=` +
      encodeURIComponent(subject) +
      "&body=" +
      encodeURIComponent(body);
    form.innerHTML = `
      <div class="form-success">
        <div class="form-success__icon"><svg width="22" height="22" aria-hidden="true"><use href="#i-check"/></svg></div>
        <h4>Almost there!</h4>
        <p>Your email app opened with your request addressed to <strong>${escapeHtml(EMAIL_INFO)}</strong>. Just hit send to join the list.</p>
      </div>`;
  }

  function openWaitlist(topic) {
    if (!contentBody) return;
    contentBody.innerHTML = `
      <div class="content-modal__body">
        <p class="eyebrow">Coming soon</p>
        <h3 id="contentModalTitle">${escapeHtml(topic)}</h3>
        <p>Be the first to know when <strong>${escapeHtml(topic)}</strong> opens. Leave your name and email and Asia&rsquo;s team will put you on the early-access list.</p>
        <form class="waitlist-form" id="waitlistForm">
          <div class="hp-field" aria-hidden="true">
            <label for="wl-website">Website</label>
            <input id="wl-website" name="website" type="text" tabindex="-1" autocomplete="off">
          </div>
          <div class="field">
            <label for="wl-name">Your name</label>
            <input id="wl-name" name="name" type="text" placeholder="Full name" required>
          </div>
          <div class="field">
            <label for="wl-email">Email</label>
            <input id="wl-email" name="email" type="email" placeholder="you@example.com" required>
          </div>
          <div class="form-alert" id="wlAlert" role="alert" hidden></div>
          <button class="btn btn--primary" id="wlSubmit" type="submit">
            Notify me when it launches <span class="arrow" aria-hidden="true">&#8599;</span>
          </button>
          <p class="waitlist-note">Prefer to talk now? Call or text <a href="${escapeHtml(PHONE_HREF)}"><strong>${escapeHtml(PHONE_DISPLAY)}</strong></a> or book a <a href="${escapeHtml(COACHING_URL)}" target="_blank" rel="noopener"><strong>1-on-1 coaching session</strong></a>.</p>
        </form>
      </div>`;

    const wlForm = $("#waitlistForm", contentBody);
    const wlAlert = $("#wlAlert", wlForm);
    const wlBtn = $("#wlSubmit", wlForm);

    let waitlistSubmitting = false;
    wlForm.addEventListener("submit", async (e) => {
      e.preventDefault();
      if (waitlistSubmitting) return;
      if ($("#wl-website", wlForm).value) return;
      wlAlert.hidden = true;
      wlAlert.textContent = "";

      const name = $("#wl-name", wlForm).value.trim();
      const email = $("#wl-email", wlForm).value.trim();
      if (!name || !/^\S+@\S+\.\S+$/.test(email)) {
        (!name ? $("#wl-name", wlForm) : $("#wl-email", wlForm)).focus();
        return;
      }

      if (!WAITLIST_ENDPOINT) {
        fallbackWaitlistMailto(wlForm, topic, name, email);
        return;
      }

      waitlistSubmitting = true;
      wlBtn.disabled = true;
      const orig = wlBtn.innerHTML;
      wlBtn.innerHTML = "<span>Saving&hellip;</span>";

      const postWaitlist = async () =>
        fetch(WAITLIST_ENDPOINT, {
          method: "POST",
          headers: {
            "Content-Type": "application/json",
            Accept: "application/json",
            "X-DCS-Nonce": formNonce
          },
          body: JSON.stringify({ name, email, topic, website: "" })
        });

      try {
        let res = await postWaitlist();
        if (res.status === 403 && (await refreshNonce())) {
          res = await postWaitlist();
        }
        if (res.ok) {
          wlForm.innerHTML = `
            <div class="form-success" role="status">
              <div class="form-success__icon"><svg width="22" height="22" aria-hidden="true"><use href="#i-check"/></svg></div>
              <h4>You&rsquo;re on the list!</h4>
              <p>Thanks, ${escapeHtml(name)}. We&rsquo;ll reach out to <strong>${escapeHtml(email)}</strong> as soon as <strong>${escapeHtml(topic)}</strong> opens.</p>
            </div>`;
          return;
        }
        if (res.status === 404 || res.status === 405) {
          fallbackWaitlistMailto(wlForm, topic, name, email);
          return;
        }
        const errData = await res.json().catch(() => null);
        wlAlert.textContent =
          (errData && errData.message) ||
          `Could not save your request right now. Please email ${EMAIL_INFO}.`;
        wlAlert.hidden = false;
      } catch (_) {
        fallbackWaitlistMailto(wlForm, topic, name, email);
        return;
      } finally {
        waitlistSubmitting = false;
        if (document.contains(wlBtn)) {
          wlBtn.disabled = false;
          wlBtn.innerHTML = orig;
        }
      }
    });

    openModal(contentModal);
  }
  $$("[data-waitlist]").forEach((el) =>
    el.addEventListener("click", () => openWaitlist(el.dataset.waitlist))
  );

  /* Delegated actions inside content modal */
  if (contentBody) {
    contentBody.addEventListener("click", (e) => {
      const plansBtn = e.target.closest("[data-send-plans]");
      if (plansBtn) {
        const contactEl = $("#contact");
        if (contactEl) {
          setProjectType(plansBtn.dataset.sendPlans);
          closeModal(contentModal, false);
          contactEl.scrollIntoView({ behavior: reduceMotion ? "auto" : "smooth" });
          setTimeout(() => {
            const nameInput = $("#q-name");
            if (nameInput) nameInput.focus({ preventScroll: true });
          }, reduceMotion ? 0 : 500);
        } else {
          closeModal(contentModal, false);
          window.location.href = CFG.contactUrl || "/#contact";
        }
        return;
      }
      const closeLink = e.target.closest("[data-close-modal]");
      if (closeLink) closeModal(contentModal, false);
    });
  }

  /* Pre-select project type from audience / CTA links */
  document.addEventListener("click", (e) => {
    const trigger = e.target.closest("[data-project-type]");
    if (trigger) setProjectType(trigger.dataset.projectType);
  });

  /* ---------------- Quote form: drag/drop + validation + submit ---------------- */
  const form = $("#quoteForm");
  if (form) {
    const dropzone = $("#dropzone");
    const fileInput = $("#q-files");
    const fileList = $("#fileList");
    const formAlert = $("#formAlert");
    const submitBtn = $("#quoteSubmit");
    const messageField = $("#q-message");

    const MAX_FILE_SIZE = (CFG.maxFileSizeMb || 25) * 1024 * 1024;
    const MAX_FILES = CFG.maxFiles || 8;
    const ALLOWED_EXT = ["pdf", "dwg", "dxf", "jpg", "jpeg", "png", "heic"];
    let selectedFiles = [];
    let submitting = false;

    if (messageField) {
      messageField.addEventListener("input", () => {
        messageField.style.height = "auto";
        messageField.style.height = Math.min(messageField.scrollHeight, 220) + "px";
      });
    }

    const formatSize = (bytes) =>
      bytes >= 1048576
        ? (bytes / 1048576).toFixed(1) + " MB"
        : Math.max(1, Math.ceil(bytes / 1024)) + " KB";

    function showAlert(msg) {
      if (!formAlert) return;
      if (!msg) {
        formAlert.hidden = true;
        formAlert.textContent = "";
        return;
      }
      formAlert.textContent = msg;
      formAlert.hidden = false;
    }

    function renderFiles() {
      if (!fileList) return;
      fileList.innerHTML = "";
      selectedFiles.forEach((file, idx) => {
        const li = document.createElement("li");
        li.className = "file-item";
        const left = document.createElement("div");
        left.style.minWidth = "0";
        const name = document.createElement("span");
        name.className = "file-item__name";
        name.textContent = file.name;
        const size = document.createElement("span");
        size.className = "file-item__size";
        size.textContent = formatSize(file.size);
        left.append(name, size);

        const remove = document.createElement("button");
        remove.type = "button";
        remove.className = "file-item__remove";
        remove.textContent = "Remove";
        remove.setAttribute("aria-label", `Remove ${file.name}`);
        remove.addEventListener("click", (e) => {
          e.preventDefault();
          e.stopPropagation();
          selectedFiles.splice(idx, 1);
          renderFiles();
        });
        li.append(left, remove);
        fileList.appendChild(li);
      });
    }

    function addFiles(fileListIn) {
      showAlert("");
      const incoming = [...fileListIn];
      for (const file of incoming) {
        if (selectedFiles.length >= MAX_FILES) {
          showAlert(`You can attach up to ${MAX_FILES} files.`);
          break;
        }
        const ext = file.name.split(".").pop().toLowerCase();
        if (!ALLOWED_EXT.includes(ext)) {
          showAlert(`"${file.name}" isn't supported. Please use PDF, DWG, DXF, JPG, PNG or HEIC.`);
          continue;
        }
        if (file.size > MAX_FILE_SIZE) {
          showAlert(`"${file.name}" is over ${CFG.maxFileSizeMb || 25} MB. Please attach a smaller file.`);
          continue;
        }
        const dupe = selectedFiles.some(
          (f) => f.name === file.name && f.size === file.size && f.lastModified === file.lastModified
        );
        if (!dupe) selectedFiles.push(file);
      }
      if (fileInput) fileInput.value = "";
      renderFiles();
    }

    if (fileInput) {
      fileInput.addEventListener("change", () => addFiles(fileInput.files));
    }
    if (dropzone) {
      ["dragenter", "dragover"].forEach((evt) =>
        dropzone.addEventListener(evt, (e) => {
          e.preventDefault();
          dropzone.classList.add("is-dragover");
        })
      );
      ["dragleave", "drop"].forEach((evt) =>
        dropzone.addEventListener(evt, (e) => {
          e.preventDefault();
          dropzone.classList.remove("is-dragover");
        })
      );
      dropzone.addEventListener("drop", (e) => {
        if (e.dataTransfer && e.dataTransfer.files.length) addFiles(e.dataTransfer.files);
      });
    }

    function validateField(input) {
      const field = input.closest(".field");
      if (!field) return true;
      let valid = true;
      if (input.required && !input.value.trim()) valid = false;
      if (input.type === "email" && input.value.trim() && !/^\S+@\S+\.\S+$/.test(input.value.trim()))
        valid = false;
      field.classList.toggle("has-error", !valid);
      input.setAttribute("aria-invalid", String(!valid));
      return valid;
    }

    ["#q-name", "#q-email", "#q-phone"].forEach((sel) => {
      const input = $(sel, form);
      if (!input) return;
      input.addEventListener("blur", () => validateField(input));
      input.addEventListener("input", () => {
        if (input.closest(".field").classList.contains("has-error")) validateField(input);
      });
    });

    function renderSuccess(title, message) {
      const card = form.closest(".quote-card");
      card.innerHTML = `
        <div class="form-success" role="status" tabindex="-1">
          <div class="form-success__icon">
            <svg width="24" height="24" aria-hidden="true"><use href="#i-check"/></svg>
          </div>
          <h3>${escapeHtml(title)}</h3>
          <p>${message}</p>
          <div class="content-modal__actions">
            <a class="btn btn--primary" href="${escapeHtml(BOOKING_URL)}" target="_blank" rel="noopener">
              Book a walkthrough online <span class="arrow" aria-hidden="true">&#8599;</span>
            </a>
            <a class="btn btn--light" href="${escapeHtml(PHONE_HREF)}">Call ${escapeHtml(PHONE_DISPLAY)}</a>
          </div>
        </div>`;
      $(".form-success", card).focus({ preventScroll: true });
    }

    function sendViaEmail() {
      const val = (id) => {
        const el = $(id, form);
        return el ? el.value.trim() : "";
      };
      const type = val("#q-type") || "General inquiry";
      const lines = [
        `Name: ${val("#q-name")}`,
        `Company: ${val("#q-company") || "—"}`,
        `Email: ${val("#q-email")}`,
        `Phone: ${val("#q-phone")}`,
        `Project type: ${type}`,
        `Property: ${val("#q-address") || "—"}`,
        "",
        val("#q-message") || "(No additional details provided)"
      ];
      if (selectedFiles.length) {
        lines.push("", `Files to attach: ${selectedFiles.map((f) => f.name).join(", ")}`);
      }
      const mailto =
        `mailto:${encodeURIComponent(EMAIL_ESTIMATES)}?subject=` +
        encodeURIComponent(`Estimate request: ${type} (${val("#q-name")})`) +
        "&body=" +
        encodeURIComponent(lines.join("\n"));
      window.location.href = mailto;

      const fileNote = selectedFiles.length
        ? `Please attach your ${selectedFiles.length} file${selectedFiles.length > 1 ? "s" : ""} in your email app and hit send.`
        : "Just hit send in your email app to finish.";
      renderSuccess(
        "Almost there.",
        `Your email app opened with your project details addressed to <strong>${escapeHtml(EMAIL_ESTIMATES)}</strong>. ${fileNote} Asia&rsquo;s team replies within one business day.`
      );
    }

    function buildFormData() {
      const data = new FormData(form);
      data.delete("blueprints");
      // PHP requires "blueprints[]" to receive multiple files under $_FILES['blueprints'].
      const fieldName = IS_EXTERNAL_QUOTE ? "blueprints" : "blueprints[]";
      selectedFiles.forEach((f) => data.append(fieldName, f, f.name));
      return data;
    }

    form.addEventListener("submit", async (e) => {
      e.preventDefault();
      if (submitting) return;
      showAlert("");

      const hp = $("#q-website", form);
      if (hp && hp.value) return;

      const required = [$("#q-name", form), $("#q-email", form), $("#q-phone", form)].filter(Boolean);
      const firstInvalid = required.find((input) => !validateField(input));
      if (firstInvalid) {
        firstInvalid.focus();
        return;
      }

      if (!QUOTE_ENDPOINT) {
        sendViaEmail();
        return;
      }

      submitting = true;
      submitBtn.disabled = true;
      const originalLabel = submitBtn.innerHTML;
      submitBtn.innerHTML = "<span>Sending&hellip;</span>";

      const postQuote = async () => {
        const headers = { Accept: "application/json" };
        if (!IS_EXTERNAL_QUOTE && formNonce) {
          headers["X-DCS-Nonce"] = formNonce;
        }
        return fetch(QUOTE_ENDPOINT, {
          method: "POST",
          body: buildFormData(),
          headers
        });
      };

      try {
        let res = await postQuote();
        if (!IS_EXTERNAL_QUOTE && res.status === 403 && (await refreshNonce())) {
          res = await postQuote();
        }
        if (res.ok) {
          const count = selectedFiles.length;
          renderSuccess(
            "Request received.",
            `${count ? `${count} file${count > 1 ? "s" : ""} uploaded. ` : ""}Thank you &mdash; Asia&rsquo;s team will review your project and reply within one business day.`
          );
          return;
        }
        if (res.status === 422 || res.status === 429) {
          const payload = await res.json().catch(() => null);
          showAlert(
            (payload && payload.message) ||
              "Please check your required fields and file types (up to 8 files, 25 MB each)."
          );
        } else if (res.status === 404 || res.status === 405 || res.status === 501) {
          sendViaEmail();
          return;
        } else {
          showAlert(
            `We couldn't send your request automatically. Please try again or email ${EMAIL_ESTIMATES}.`
          );
        }
      } catch (_) {
        sendViaEmail();
        return;
      } finally {
        submitting = false;
        if (document.contains(submitBtn)) {
          submitBtn.disabled = false;
          submitBtn.innerHTML = originalLabel;
        }
      }
    });
  }

  /* ---------------- Toast helper ---------------- */
  const toastEl = $("#dcsToast");
  let toastTimer = null;
  function showToast(message) {
    if (!toastEl || !message) return;
    toastEl.textContent = message;
    toastEl.setAttribute("aria-hidden", "false");
    toastEl.classList.add("is-visible");
    window.clearTimeout(toastTimer);
    toastTimer = window.setTimeout(() => {
      toastEl.classList.remove("is-visible");
      toastEl.setAttribute("aria-hidden", "true");
    }, 2400);
  }

  /* ---------------- Hero Detroit Build Reel ---------------- */
  let reelControl = null;
  const heroReel = $("#heroReel");
  const reelData = Array.isArray(CFG.heroReel) ? CFG.heroReel : [];
  if (heroReel && reelData.length > 1) {
    const slides = $$(".hero-reel__slide", heroReel);
    const bars = $$(".hero-reel__bar", heroReel);
    const stageLabel = $("#heroReelStage");
    const countLabel = $("#heroReelCount");
    const openBtn = $("#heroReelOpen");
    const openLabel = $("#heroReelOpenLabel");
    const captionLink = $("#heroCaptionLink");
    const captionText = $("#heroCaptionText");
    const prevBtn = $("#heroReelPrev");
    const nextBtn = $("#heroReelNext");
    const toggleBtn = $("#heroReelToggle");

    const DURATION = 5600;
    let current = 0;
    let paused = isMotionStopped();
    let timer = null;

    function syncReelUI(idx) {
      slides.forEach((s, i) => {
        const active = i === idx;
        s.classList.toggle("is-active", active);
        s.setAttribute("aria-hidden", active ? "false" : "true");

      });

      bars.forEach((b, i) => {
        b.classList.toggle("is-done", i < idx);
        b.classList.remove("is-active");
        b.setAttribute("aria-selected", i === idx ? "true" : "false");
        if (i === idx) {
          void b.offsetWidth;
          b.classList.add("is-active");
        }
      });

      const meta = reelData[idx];
      if (countLabel) {
        const cur = String(idx + 1).padStart(2, "0");
        const total = String(slides.length).padStart(2, "0");
        countLabel.textContent = `${cur} / ${total}`;
      }
      if (meta) {
        if (stageLabel) stageLabel.textContent = meta.stage || "";
        if (openBtn && meta.slug) openBtn.dataset.gallery = meta.slug;
        if (openLabel) openLabel.textContent = meta.project || "";
        if (captionLink && meta.slug) captionLink.dataset.gallery = meta.slug;
        if (captionText) {
          captionText.textContent = `${meta.project || ""}  /  ${meta.type || ""}`;
        }
      }
    }

    function scheduleNext() {
      window.clearTimeout(timer);
      if (paused || isMotionStopped() || document.hidden) return;
      timer = window.setTimeout(() => goToSlide((current + 1) % slides.length), DURATION);
    }

    function goToSlide(idx) {
      current = (idx + slides.length) % slides.length;
      syncReelUI(current);
      scheduleNext();
    }

    function setPaused(nextPaused, userTriggered = false) {
      paused = Boolean(nextPaused);
      heroReel.classList.toggle("is-paused", paused);
      if (toggleBtn) {
        toggleBtn.setAttribute("aria-pressed", String(paused));
        toggleBtn.setAttribute(
          "aria-label",
          paused ? "Play build reel" : "Pause build reel"
        );
      }
      if (paused) {
        window.clearTimeout(timer);
      } else {
        if (userTriggered) syncReelUI(current);
        scheduleNext();
      }
    }

    if (prevBtn) prevBtn.addEventListener("click", () => goToSlide(current - 1));
    if (nextBtn) nextBtn.addEventListener("click", () => goToSlide(current + 1));
    if (toggleBtn) toggleBtn.addEventListener("click", () => setPaused(!paused, true));
    bars.forEach((b) =>
      b.addEventListener("click", () => {
        const idx = parseInt(b.dataset.reelGoto || "0", 10);
        if (!Number.isNaN(idx)) goToSlide(idx);
      })
    );

    document.addEventListener("visibilitychange", () => {
      if (document.hidden) window.clearTimeout(timer);
      else scheduleNext();
    });

    /* Touch swipe support on Hero Build Reel */
    let reelSwipeX = 0;
    let reelSwipeY = 0;
    heroReel.addEventListener(
      "touchstart",
      (e) => {
        if (e.touches.length !== 1) return;
        reelSwipeX = e.touches[0].clientX;
        reelSwipeY = e.touches[0].clientY;
      },
      { passive: true }
    );
    heroReel.addEventListener(
      "touchend",
      (e) => {
        if (!e.changedTouches.length) return;
        const dx = e.changedTouches[0].clientX - reelSwipeX;
        const dy = e.changedTouches[0].clientY - reelSwipeY;
        if (Math.abs(dx) > 40 && Math.abs(dx) > Math.abs(dy) * 1.2) {
          goToSlide(current + (dx < 0 ? 1 : -1));
        }
      },
      { passive: true }
    );

    reelControl = { setPaused };
    syncReelUI(0);
    setPaused(paused);
  }

  /* ---------------- Animated Stat Counters ---------------- */
  const counterEls = $$("[data-count-target]");
  if (counterEls.length && "IntersectionObserver" in window && !isMotionStopped()) {
    const animateCounter = (el) => {
      if (el.dataset.counted === "1") return;
      el.dataset.counted = "1";
      const target = parseInt(el.dataset.countTarget || "0", 10);
      const prefix = el.dataset.countPrefix || "";
      const suffix = el.dataset.countSuffix || "";
      if (!target || isMotionStopped()) {
        el.textContent = `${prefix}${target}${suffix}`;
        return;
      }
      const duration = target > 50 ? 1150 : 850;
      const start = performance.now();
      const tick = (now) => {
        if (isMotionStopped()) {
          el.textContent = `${prefix}${target}${suffix}`;
          return;
        }
        const t = Math.min(1, (now - start) / duration);
        const eased = 1 - Math.pow(1 - t, 3);
        const val = Math.max(1, Math.round(target * eased));
        el.textContent = `${prefix}${val}${suffix}`;
        if (t < 1) window.requestAnimationFrame(tick);
        else el.textContent = `${prefix}${target}${suffix}`;
      };
      window.requestAnimationFrame(tick);
    };
    const co = new IntersectionObserver(
      (entries, obs) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            animateCounter(entry.target);
            obs.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.45 }
    );
    counterEls.forEach((el) => co.observe(el));
  }

  /* ---------------- Interactive Before & After Comparison Slider ---------------- */
  let baControl = null;
  const baShowcase = $("#baShowcase");
  const baPairs = Array.isArray(CFG.beforeAfter) ? CFG.beforeAfter : [];
  if (baShowcase && baPairs.length) {
    const baStage = $("#baStage");
    const baRange = $("#baRange");
    const baBeforeImg = $("#baBeforeImg");
    const baAfterImg = $("#baAfterImg");
    const baBeforeLabel = $("#baBeforeLabel");
    const baAfterLabel = $("#baAfterLabel");
    const baTitle = $("#baTitle");
    const baScope = $("#baScope");
    const baOpenGallery = $("#baOpenGallery");
    const baSweepBtn = $("#baSweepBtn");
    const baTabs = $$(".ba-tab", baShowcase);

    let sweepRaf = null;
    let sweeping = false;
    let teaserDone = false;
    let userTouched = false;

    function setBaPos(pct) {
      const clamped = Math.min(98, Math.max(2, Number(pct)));
      if (baStage) baStage.style.setProperty("--ba-pos", `${clamped.toFixed(2)}%`);
      if (baRange && document.activeElement !== baRange) {
        baRange.value = String(Math.round(clamped));
      }
    }

    function stopSweep() {
      sweeping = false;
      if (sweepRaf) {
        window.cancelAnimationFrame(sweepRaf);
        sweepRaf = null;
      }
      if (baSweepBtn) {
        baSweepBtn.classList.remove("is-playing");
        baSweepBtn.setAttribute("aria-pressed", "false");
        const span = $("span", baSweepBtn);
        if (span) span.textContent = "Auto-compare";
      }
    }

    function startSweep() {
      if (isMotionStopped()) return;
      stopSweep();
      sweeping = true;
      if (baSweepBtn) {
        baSweepBtn.classList.add("is-playing");
        baSweepBtn.setAttribute("aria-pressed", "true");
        const span = $("span", baSweepBtn);
        if (span) span.textContent = "Stop sweep";
      }
      const startTime = performance.now();
      const loop = (now) => {
        if (!sweeping || isMotionStopped()) {
          stopSweep();
          return;
        }
        const elapsed = (now - startTime) / 1000;
        const pct = 50 + Math.sin(elapsed * 1.15) * 36;
        setBaPos(pct);
        sweepRaf = window.requestAnimationFrame(loop);
      };
      sweepRaf = window.requestAnimationFrame(loop);
    }

    function runTeaser() {
      if (teaserDone || userTouched || isMotionStopped()) return;
      teaserDone = true;
      const startTime = performance.now();
      const dur = 2100;
      const tick = (now) => {
        if (userTouched || sweeping || isMotionStopped()) return;
        const p = Math.min(1, (now - startTime) / dur);
        const wave = Math.sin(p * Math.PI * 2) * (1 - p * 0.35) * 26;
        setBaPos(50 + wave);
        if (p < 1) window.requestAnimationFrame(tick);
        else setBaPos(50);
      };
      window.requestAnimationFrame(tick);
    }

    function selectPair(idx) {
      const pair = baPairs[idx];
      if (!pair) return;
      baTabs.forEach((t, i) => {
        const active = i === idx;
        t.classList.toggle("is-active", active);
        t.setAttribute("aria-selected", String(active));
      });
      if (baBeforeImg) {
        baBeforeImg.src = pair.before_src;
        baBeforeImg.alt = pair.before_alt || "";
      }
      if (baAfterImg) {
        baAfterImg.src = pair.after_src;
        baAfterImg.alt = pair.after_alt || "";
      }
      if (baBeforeLabel) baBeforeLabel.textContent = pair.before_label || "Before";
      if (baAfterLabel) baAfterLabel.textContent = pair.after_label || "After";
      if (baTitle) baTitle.textContent = pair.title || "";
      if (baScope) baScope.textContent = pair.scope || "";
      if (baOpenGallery && pair.gallery_slug) {
        baOpenGallery.dataset.gallery = pair.gallery_slug;
      }
      setBaPos(pair.start_pct || 50);
    }

    if (baRange) {
      baRange.addEventListener("input", () => {
        userTouched = true;
        if (sweeping) stopSweep();
        if (baStage) {
          baStage.classList.add("is-interacted");
          baStage.style.setProperty("--ba-pos", `${baRange.value}%`);
        }
      });
      baRange.addEventListener("pointerdown", () => {
        userTouched = true;
        if (sweeping) stopSweep();
        if (baStage) {
          baStage.classList.add("is-dragging", "is-interacted");
        }
      });
      window.addEventListener("pointerup", () => {
        if (baStage) baStage.classList.remove("is-dragging");
      });
    }

    baTabs.forEach((tab) =>
      tab.addEventListener("click", () => {
        const idx = parseInt(tab.dataset.baIndex || "0", 10);
        if (!Number.isNaN(idx)) {
          if (baStage && !isMotionStopped()) {
            baStage.classList.add("is-switching");
            window.setTimeout(() => baStage.classList.remove("is-switching"), 180);
          }
          selectPair(idx);
        }
      })
    );

    if (baSweepBtn) {
      baSweepBtn.addEventListener("click", () => {
        userTouched = true;
        if (sweeping) stopSweep();
        else startSweep();
      });
    }

    if ("IntersectionObserver" in window && !isMotionStopped()) {
      const bo = new IntersectionObserver(
        (entries, obs) => {
          entries.forEach((entry) => {
            if (entry.isIntersecting) {
              window.setTimeout(runTeaser, 450);
              obs.unobserve(entry.target);
            }
          });
        },
        { threshold: 0.4 }
      );
      bo.observe(baShowcase);
    }

    baControl = { stopSweep };
  }

  /* ---------------- Interactive Process Build Progress Meter ---------------- */
  const processStepsWrap = $("#processSteps");
  if (processStepsWrap) {
    const steps = $$(".process-step", processStepsWrap);
    const fill = $("#processFill");
    const pctEl = $("#processPct");
    const track = $("#processTrack");
    const deliverableEl = $("#processDeliverable");
    const processSection = $("#process");
    let manuallyLocked = false;

    function activateStep(stepIndex) {
      const clamped = Math.min(steps.length, Math.max(1, stepIndex));
      const target = steps[clamped - 1];
      if (!target) return;
      const pct = parseInt(target.dataset.pct || String(clamped * 25), 10);
      steps.forEach((el, i) => {
        el.classList.toggle("is-active", i + 1 === clamped);
        el.classList.toggle("is-complete", i + 1 < clamped);
      });
      if (fill) fill.style.width = `${pct}%`;
      if (pctEl) pctEl.textContent = `${pct}%`;
      if (track) track.setAttribute("aria-valuenow", String(pct));
      if (deliverableEl && target.dataset.deliverable) {
        deliverableEl.textContent = target.dataset.deliverable;
      }
    }

    steps.forEach((step, idx) => {
      const num = idx + 1;
      step.addEventListener("mouseenter", () => activateStep(num));
      step.addEventListener("focus", () => activateStep(num));
      step.addEventListener("click", () => {
        manuallyLocked = true;
        activateStep(num);
      });
      step.addEventListener("keydown", (e) => {
        if (e.key === "Enter" || e.key === " ") {
          e.preventDefault();
          manuallyLocked = true;
          activateStep(num);
        }
      });
    });

    if (processSection && !isMotionStopped()) {
      const syncProcessOnScroll = () => {
        if (manuallyLocked || isMotionStopped()) return;
        const rect = processSection.getBoundingClientRect();
        const vh = window.innerHeight || 800;
        if (rect.top > vh || rect.bottom < 0) return;
        const progress = Math.min(1, Math.max(0, (vh * 0.72 - rect.top) / (rect.height + vh * 0.18)));
        const stepNum = Math.min(4, Math.max(1, Math.ceil(progress * 4)));
        activateStep(stepNum);
      };
      window.addEventListener("scroll", syncProcessOnScroll, { passive: true });
    }
  }

  /* ---------------- NAICS Drawer & One-Click Copy Chips ---------------- */
  const naicsDrawer = $("#naicsDrawer");
  const naicsToggle = $("#naicsToggle");
  const naicsPanel = $("#naicsPanel");
  if (naicsToggle && naicsPanel) {
    const syncNaicsFocusables = (open) => {
      $$("button, a", naicsPanel).forEach((el) => {
        el.tabIndex = open ? 0 : -1;
      });
    };
    syncNaicsFocusables(false);
    naicsToggle.addEventListener("click", () => {
      const nextOpen = naicsToggle.getAttribute("aria-expanded") !== "true";
      naicsToggle.setAttribute("aria-expanded", String(nextOpen));
      naicsPanel.setAttribute("aria-hidden", String(!nextOpen));
      if (naicsDrawer) naicsDrawer.classList.toggle("is-open", nextOpen);
      else naicsPanel.hidden = !nextOpen;
      syncNaicsFocusables(nextOpen);
    });
  }

  async function copyText(text) {
    if (navigator.clipboard && navigator.clipboard.writeText) {
      try {
        await navigator.clipboard.writeText(text);
        return true;
      } catch (_) {
        /* fall through to legacy textarea copy */
      }
    }
    const ta = document.createElement("textarea");
    ta.value = text;
    ta.setAttribute("readonly", "");
    ta.style.position = "fixed";
    ta.style.opacity = "0";
    document.body.appendChild(ta);
    ta.select();
    let ok = false;
    try {
      ok = document.execCommand("copy");
    } catch (_) {
      ok = false;
    }
    document.body.removeChild(ta);
    return ok;
  }

  $$("[data-copy-text]").forEach((btn) => {
    let resetTimer = null;
    btn.addEventListener("click", async () => {
      const text = btn.dataset.copyText || "";
      if (!text) return;
      const ok = await copyText(text);
      if (ok) {
        btn.classList.add("is-copied");
        const tag = $(".naics-card__copy", btn);
        if (tag) {
          if (!tag.dataset.orig) tag.dataset.orig = tag.textContent;
          tag.textContent = "Copied ✓";
        }
        window.clearTimeout(resetTimer);
        resetTimer = window.setTimeout(() => {
          btn.classList.remove("is-copied");
          if (tag && tag.dataset.orig) tag.textContent = tag.dataset.orig;
        }, 1600);
      }
      showToast(ok ? `Copied ${text}` : text);
    });
  });

  /* ---------------- YouTube Video Cinema Lightbox ---------------- */
  const videoModal = $("#videoModal");
  const videoFrame = $("#videoModalFrame");
  const videoTitle = $("#videoModalTitle");
  const videoExt = $("#videoModalExt");

  function openVideoCinema(embedUrl, title, externalUrl) {
    if (!videoModal || !videoFrame || !embedUrl) return;
    if (reelControl) reelControl.setPaused(true);
    videoFrame.innerHTML = "";
    const iframe = document.createElement("iframe");
    iframe.src = embedUrl;
    iframe.title = title || "Denson Construction Services video";
    iframe.allow =
      "accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share";
    iframe.allowFullscreen = true;
    iframe.referrerPolicy = "strict-origin-when-cross-origin";
    videoFrame.appendChild(iframe);
    if (videoTitle) videoTitle.textContent = title || "";
    if (videoExt) videoExt.href = externalUrl || CFG.youtubeChannel || "#";
    openModal(videoModal);
  }

  $$("[data-video-embed]").forEach((trigger) => {
    trigger.addEventListener("click", (e) => {
      if (e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
      const embed = trigger.dataset.videoEmbed;
      if (!embed || !videoModal) return;
      e.preventDefault();
      openVideoCinema(embed, trigger.dataset.videoTitle, trigger.dataset.videoExternal);
    });
  });

  /* ---------------- FAQ Accordion ---------------- */
  const faqAccordion = $("#faqAccordion");
  if (faqAccordion) {
    const items = $$(".faq-item", faqAccordion);
    items.forEach((item) => {
      const btn = $(".faq-item__btn", item);
      if (!btn) return;
      btn.addEventListener("click", () => {
        const isOpen = item.classList.contains("is-open");
        items.forEach((other) => {
          other.classList.remove("is-open");
          const ob = $(".faq-item__btn", other);
          if (ob) ob.setAttribute("aria-expanded", "false");
        });
        if (!isOpen) {
          item.classList.add("is-open");
          btn.setAttribute("aria-expanded", "true");
        }
      });
    });
  }

  /* ---------------- Floating Accessibility Toolbar ---------------- */
  const a11yWidget = $("#a11yWidget");
  const a11yToggle = $("#a11yToggle");
  const a11yPanel = $("#a11yPanel");
  const a11yClose = $("#a11yClose");
  const a11yReset = $("#a11yReset");
  const A11Y_KEY = "dcs_a11y_v1";
  const a11yModes = ["large-text", "high-contrast", "stop-motion", "readable-font"];

  function readA11yPrefs() {
    try {
      const raw = window.localStorage.getItem(A11Y_KEY);
      const parsed = raw ? JSON.parse(raw) : {};
      return parsed && typeof parsed === "object" && !Array.isArray(parsed) ? parsed : {};
    } catch (_) {
      return {};
    }
  }
  function saveA11yPrefs(prefs) {
    try {
      window.localStorage.setItem(A11Y_KEY, JSON.stringify(prefs));
    } catch (_) {
      /* ignore private-mode storage errors */
    }
  }
  function applyA11yPrefs(prefs) {
    let activeCount = 0;
    a11yModes.forEach((mode) => {
      const active = Boolean(prefs[mode]);
      if (active) activeCount += 1;
      document.documentElement.classList.toggle(`a11y-${mode}`, active);
      const btn = a11yWidget ? $(`[data-a11y="${mode}"]`, a11yWidget) : null;
      if (btn) {
        btn.setAttribute("aria-pressed", String(active));
        const pill = $(".a11y-opt__pill", btn);
        if (pill) pill.textContent = active ? "On" : "Off";
      }
    });
    if (a11yToggle) {
      a11yToggle.classList.toggle("has-active", activeCount > 0);
    }
    if (prefs["stop-motion"]) {
      if (reelControl) reelControl.setPaused(true);
      if (baControl) baControl.stopSweep();
      $$(".reveal").forEach((el) => el.classList.add("is-visible"));
    }
  }

  if (a11yWidget && a11yToggle && a11yPanel) {
    let prefs = readA11yPrefs();
    applyA11yPrefs(prefs);

    const setPanelOpen = (open) => {
      a11yPanel.hidden = !open;
      a11yToggle.setAttribute("aria-expanded", String(open));
    };

    a11yToggle.addEventListener("click", () => setPanelOpen(a11yPanel.hidden));
    if (a11yClose) {
      a11yClose.addEventListener("click", () => {
        setPanelOpen(false);
        a11yToggle.focus();
      });
    }
    document.addEventListener("click", (e) => {
      if (!a11yPanel.hidden && !a11yWidget.contains(e.target)) {
        setPanelOpen(false);
      }
    });

    $$("[data-a11y]", a11yPanel).forEach((btn) => {
      btn.addEventListener("click", () => {
        const mode = btn.dataset.a11y;
        prefs[mode] = !prefs[mode];
        saveA11yPrefs(prefs);
        applyA11yPrefs(prefs);
      });
    });

    if (a11yReset) {
      a11yReset.addEventListener("click", () => {
        prefs = {};
        saveA11yPrefs(prefs);
        applyA11yPrefs(prefs);
        if (reelControl && !reduceMotion) reelControl.setPaused(false);
        showToast("Accessibility preferences reset");
      });
    }
  }

  motionPreference.addEventListener("change", (event) => {
    reduceMotion = event.matches;
    if (reduceMotion) {
      if (reelControl) reelControl.setPaused(true);
      if (baControl) baControl.stopSweep();
      $$(".reveal").forEach(el => el.classList.add("is-visible"));
    }
    // Do not silently resume a carousel the visitor may have paused.
  });

  /* Tab lists: arrow / Home / End navigation and one keyboard entry point. */
  $$("[role=tablist]").forEach(list => {
    const syncTabs = () => {
      $$("[role=tab]", list).forEach(tab => {
        tab.tabIndex = tab.getAttribute("aria-selected") === "true" ? 0 : -1;
      });
    };
    syncTabs();
    new MutationObserver(syncTabs).observe(list, {
      subtree: true, attributes: true, attributeFilter: ["aria-selected"]
    });
    list.addEventListener("keydown", event => {
      if (!["ArrowLeft", "ArrowRight", "Home", "End"].includes(event.key)) return;
      const tabs = $$("[role=tab]", list).filter(tab => !tab.disabled && tab.offsetParent !== null);
      const current = tabs.indexOf(document.activeElement);
      if (current < 0 || !tabs.length) return;
      event.preventDefault();
      const next = event.key === "Home" ? 0 : event.key === "End" ? tabs.length - 1 :
        (current + (event.key === "ArrowRight" ? 1 : -1) + tabs.length) % tabs.length;
      tabs[next].focus();
      tabs[next].click();
    });
  });

  /* ---------------- Footer year ---------------- */
  const footerYear = $("#footerYear");
  if (footerYear) {
    footerYear.textContent = String(new Date().getFullYear());
  }
})();
