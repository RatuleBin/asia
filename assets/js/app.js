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
  const reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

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

  /* ---------------- Sticky header & scrollspy ---------------- */
  const header = $("#siteHeader");
  if (header) {
    const onScroll = () => {
      header.classList.toggle("is-scrolled", window.scrollY > 12);
      if (window.scrollY < 450 && CFG.isFrontPage) {
        $$(".nav__links a.is-active").forEach((l) => l.classList.remove("is-active"));
      }
    };
    window.addEventListener("scroll", onScroll, { passive: true });
    onScroll();
  }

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
    const openGalleryEl = $("#galleryModal.is-open");
    const openContentEl = $("#contentModal.is-open");
    const activeLayer = openContentEl || openGalleryEl || $(".mobile-menu.is-open");
    if (!activeLayer) return;

    if (e.key === "Escape") {
      e.preventDefault();
      if (openContentEl || openGalleryEl) closeModal(activeLayer);
      else closeMenu();
      return;
    }
    if (openGalleryEl && !openContentEl) {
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

  $$("[data-gallery]").forEach((el) =>
    el.addEventListener("click", () => {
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
    el.addEventListener("click", () => openService(el.dataset.service))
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

    wlForm.addEventListener("submit", async (e) => {
      e.preventDefault();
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
        if (document.contains(submitBtn)) {
          submitBtn.disabled = false;
          submitBtn.innerHTML = originalLabel;
        }
      }
    });
  }

  /* ---------------- Footer year ---------------- */
  const footerYear = $("#footerYear");
  if (footerYear) {
    footerYear.textContent = String(new Date().getFullYear());
  }
})();
