/* ==========================================================================
   Denson Construction Services — Interactions
   Vanilla JS, zero dependencies. Progressive enhancement throughout.
   ========================================================================== */
(() => {
  "use strict";

  const BOOKING_URL =
    "https://square.site/book/DFAZTTCA293FX/denson-construction-services-llc-detroit-mi";

  /* On the production domain, use the existing /api/quote endpoint.
     Anywhere else (preview / static hosting), set window.DCS_QUOTE_ENDPOINT
     to your form backend (Formspree, Basin, Cloudflare Worker, etc.), or leave
     unset to open a pre-filled email to estimates@dcsllc.pro. */
  const QUOTE_ENDPOINT =
    window.DCS_QUOTE_ENDPOINT !== undefined
      ? window.DCS_QUOTE_ENDPOINT
      : location.hostname.endsWith("densonconstructionservices.com")
        ? "/api/quote"
        : null;

  const SERVICES = {
    renovations: {
      num: "01 / Renovations & rehabs",
      title: "Renovations & rehabs",
      img: "assets/img/svc-renovations.webp",
      alt: "Renovated bathroom with marble-look tile and new vanity in Detroit",
      formType: "Renovation or rehab",
      desc: [
        "Distressed to beautiful, top to bottom. We specialize in full gut renovations that bring Detroit's historic housing stock back to life — rebuilt with modern systems, thoughtful layouts and durable finishes.",
        "Every project starts with structural thinking, not guesswork. From lead-safe demolition and rough-ins to kitchens, baths and refinished floors, a licensed builder reviews every detail."
      ]
    },
    contracting: {
      num: "02 / General contracting",
      title: "General contracting",
      img: "assets/img/svc-contracting.webp",
      alt: "Remodeled kitchen with navy island and quartz counters in Detroit",
      formType: "General contracting",
      desc: [
        "Full-service builds with trades, schedules and permits managed for you. One experienced, accountable team from the first walkthrough to the final inspection.",
        "As a Michigan-licensed builder with WOSB, EDWOSB and WBE certifications and $2M+ general liability coverage, we deliver clear itemized quotes and weekly photo updates."
      ]
    },
    "new-construction": {
      num: "03 / New construction",
      title: "New construction",
      img: "assets/img/svc-new-construction.webp",
      alt: "Wood framing on a ground-up new construction home in Detroit",
      formType: "New construction",
      desc: [
        "Ground-up homes on Detroit lots — from underground utilities and foundations to framing, building envelope and final walkthrough.",
        "Engineer-led planning keeps your budget, energy performance and city inspections aligned so you get the keys to a home built right the first time."
      ]
    },
    energy: {
      num: "04 / Energy efficiency",
      title: "Energy efficiency",
      img: "assets/img/svc-energy.webp",
      alt: "Attic insulation installed for energy efficiency in a Detroit home",
      formType: "Energy efficiency",
      desc: [
        "BPI-certified insulation and air-sealing retrofits that cut energy bills and make older Detroit homes comfortable year-round.",
        "We treat the house as a system — identifying air leaks, upgrading attic and wall insulation, and verifying performance so your investment pays back season after season."
      ]
    },
    hvac: {
      num: "05 / Heating & cooling",
      title: "Heating & cooling",
      img: "assets/img/svc-hvac.webp",
      alt: "New furnace, ductwork and water heater installation in Detroit",
      formType: "HVAC, electrical or plumbing",
      desc: [
        "Furnaces, heat pumps, water heaters and ductwork, installed by a Universal EPA 608 certified team.",
        "Properly sized equipment and sealed ductwork keep utility costs down and every room comfortable — coordinated seamlessly with your renovation or new build."
      ]
    },
    electrical: {
      num: "06 / Electrical & plumbing",
      title: "Electrical & plumbing",
      img: "assets/img/svc-electrical.webp",
      alt: "Electrical wiring and plumbing rough-in during a Detroit rehab",
      formType: "HVAC, electrical or plumbing",
      desc: [
        "Full rewires, panel upgrades and new circuits, plus supply and drain lines, fixtures and complete bathroom rough-ins.",
        "From rough-in to the finishing fixtures, all work is permitted, inspected and built to current Michigan code."
      ]
    },
    management: {
      num: "07 / Construction management",
      title: "Construction management",
      img: "assets/img/svc-management.webp",
      alt: "New construction home under way in Detroit, framed and ready for trades",
      formType: "Construction management",
      desc: [
        "Your budget, trades and timeline, aligned. We manage subcontractors, schedules, permits and construction budgets with weekly project updates.",
        "Ideal for local and out-of-state investors who want turnkey execution, milestone-based payments and weekly video reporting from a builder in their corner."
      ]
    }
  };

  /* ---------------- Utilities ---------------- */
  const $ = (sel, ctx = document) => ctx.querySelector(sel);
  const $$ = (sel, ctx = document) => [...ctx.querySelectorAll(sel)];
  const reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

  const escapeHtml = (str) =>
    String(str).replace(/[&<>"']/g, (ch) => ({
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
    const anyOpen =
      $(".modal.is-open") || $(".mobile-menu.is-open");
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

  /* ---------------- Sticky header & scrollspy ---------------- */
  const header = $("#siteHeader");
  const onScroll = () => {
    header.classList.toggle("is-scrolled", window.scrollY > 12);
    if (window.scrollY < 450) {
      $$(".nav__links a.is-active").forEach((l) => l.classList.remove("is-active"));
    }
  };
  window.addEventListener("scroll", onScroll, { passive: true });
  onScroll();

  const navLinks = $$(".nav__links a");
  const spyMap = new Map();
  navLinks.forEach((link) => {
    const target = $(link.getAttribute("href"));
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

  /* ---------------- Mobile menu ---------------- */
  const mobileMenu = $("#mobileMenu");
  const menuOpenBtn = $("#menuOpen");
  const menuCloseBtn = $("#menuClose");

  function openMenu() {
    lastFocused = document.activeElement;
    mobileMenu.classList.add("is-open");
    mobileMenu.setAttribute("aria-hidden", "false");
    menuOpenBtn.setAttribute("aria-expanded", "true");
    lockBody(true);
    menuCloseBtn.focus();
  }
  function closeMenu(restore = true) {
    mobileMenu.classList.remove("is-open");
    mobileMenu.setAttribute("aria-hidden", "true");
    menuOpenBtn.setAttribute("aria-expanded", "false");
    lockBody(false);
    if (restore && lastFocused) lastFocused.focus();
  }
  menuOpenBtn.addEventListener("click", openMenu);
  menuCloseBtn.addEventListener("click", () => closeMenu());
  $$("[data-close-menu]", mobileMenu).forEach((el) =>
    el.addEventListener("click", () => closeMenu())
  );
  $$(".mobile-menu__links a", mobileMenu).forEach((a) =>
    a.addEventListener("click", () => closeMenu(false))
  );

  /* ---------------- Generic modal helpers ---------------- */
  function openModal(modal) {
    lastFocused = document.activeElement;
    modal.classList.add("is-open");
    modal.setAttribute("aria-hidden", "false");
    lockBody(true);
    const closeBtn = $(".modal__close", modal);
    if (closeBtn) closeBtn.focus({ preventScroll: true });
  }
  function closeModal(modal, restore = true) {
    modal.classList.remove("is-open");
    modal.setAttribute("aria-hidden", "true");
    lockBody(false);
    if (restore && lastFocused && document.contains(lastFocused)) {
      lastFocused.focus({ preventScroll: true });
    }
  }
  function closeAllModals(restore = true) {
    $$(".modal.is-open").forEach((m) => closeModal(m, restore));
  }
  $$("[data-close-modal]").forEach((el) => {
    el.addEventListener("click", (e) => {
      const modal = el.closest(".modal");
      if (modal) closeModal(modal, el.tagName !== "A");
    });
  });

  document.addEventListener("keydown", (e) => {
    const openGallery = $("#galleryModal.is-open");
    const openContent = $("#contentModal.is-open");
    const activeLayer = openContent || openGallery || $(".mobile-menu.is-open");
    if (!activeLayer) return;

    if (e.key === "Escape") {
      e.preventDefault();
      if (openContent || openGallery) closeModal(activeLayer);
      else closeMenu();
      return;
    }
    if (openGallery && !openContent) {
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
    if (!list.length) return;
    const item = list[index];
    galleryImg.src = item.src;
    galleryImg.alt = `${galleryState.project.title} — ${item.stage} photo ${index + 1}`;
    galleryBadge.textContent = item.stage;
    galleryCounter.textContent = `Photo ${index + 1} of ${list.length}${galleryState.filter !== "All" ? ` · ${galleryState.filter}` : ""}`;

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

  function applyGalleryFilter(stage) {
    const all = galleryState.project.images;
    galleryState.filter = stage;
    galleryState.list = stage === "All" ? all : all.filter((im) => im.stage === stage);
    galleryState.index = 0;
    $$(".gallery__filter", galleryFilters).forEach((b) => {
      const active = b.dataset.stage === stage;
      b.classList.toggle("is-active", active);
      b.setAttribute("aria-pressed", String(active));
    });
    renderGalleryThumbs();
  }

  function openGallery(key) {
    const project = (window.DCS_PROJECTS || {})[key];
    if (!project) return;
    galleryState.project = project;
    galleryTitle.textContent = project.title;
    galleryMeta.textContent = `${project.type} / ${project.location}`;
    galleryDesc.textContent = project.desc;

    const stages = ["All", ...new Set(project.images.map((im) => im.stage))];
    galleryFilters.innerHTML = "";
    stages.forEach((stage) => {
      const b = document.createElement("button");
      b.type = "button";
      b.className = "gallery__filter";
      b.dataset.stage = stage;
      b.textContent =
        stage === "All"
          ? `All (${project.images.length})`
          : `${stage} (${project.images.filter((im) => im.stage === stage).length})`;
      b.addEventListener("click", () => applyGalleryFilter(stage));
      galleryFilters.appendChild(b);
    });

    const typeMap = {
      "Full rehab": "Renovation or rehab",
      "Bathroom remodel": "Renovation or rehab",
      "New construction": "New construction"
    };
    galleryCta.dataset.projectType = typeMap[project.type] || "";

    applyGalleryFilter("All");
    openModal(galleryModal);
  }

  function stepGallery(delta) {
    const len = galleryState.list.length;
    if (!len) return;
    galleryState.index = (galleryState.index + delta + len) % len;
    renderGalleryPhoto();
  }
  $("#galleryPrev").addEventListener("click", () => stepGallery(-1));
  $("#galleryNext").addEventListener("click", () => stepGallery(1));

  $$("[data-gallery]").forEach((el) =>
    el.addEventListener("click", () => openGallery(el.dataset.gallery))
  );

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
    if (!svc) return;
    contentBody.innerHTML = `
      <div class="content-modal__media">
        <img src="${svc.img}" alt="${escapeHtml(svc.alt)}">
      </div>
      <div class="content-modal__body">
        <p class="eyebrow">${escapeHtml(svc.num)}</p>
        <h3 id="contentModalTitle">${escapeHtml(svc.title)}</h3>
        ${svc.desc.map((p) => `<p>${escapeHtml(p)}</p>`).join("")}
        <div class="content-modal__actions">
          <a class="btn btn--primary" href="${BOOKING_URL}" target="_blank" rel="noopener">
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
      e.preventDefault();
      openService(el.dataset.openService);
    })
  );

  function openBio() {
    contentBody.innerHTML = `
      <div class="content-modal__body">
        <p class="eyebrow">About the founder</p>
        <h3 id="contentModalTitle">Asia Denson</h3>
        <p class="eyebrow">Founder &middot; Engineer &middot; The Lady Contractor</p>
        <p>With over 15 years of experience in construction, heavy highway engineering, and project management, Asia Denson is a powerhouse in Detroit's real estate and construction industry. As the founder of Denson Construction Services, she has led renovation projects, new construction developments, and infrastructure improvements across the city.</p>
        <h4>Education &amp; engineering roots</h4>
        <p>A graduate of Jackson State University, Asia earned honors in 2006 with a B.S. in Industrial Engineering Technology, where she was a member of the Sonic Boom of the South Marching Band, NAIT, Epsilon Pi Tau and SME. She went on to earn her M.S. in Construction Management from Eastern Michigan University in 2012.</p>
        <h4>Beyond the job site</h4>
        <p>Asia is passionate about educating investors and revitalizing Detroit neighborhoods through mentorship and strategic development. Her long-term vision includes an apprenticeship program training at-risk youth, returning citizens and career changers in skilled trades like electrical, HVAC and carpentry.</p>
        <p>Guided by a "Spirit of Excellence," she volunteers with Big Brothers Big Sisters of Michigan and Habitat for Humanity, and stays active in SWE, CMAA and Detroit Young Professionals.</p>
        <div class="content-modal__actions">
          <a class="btn btn--primary" href="#contact" data-close-modal>
            Work with Asia&rsquo;s team <span class="arrow" aria-hidden="true">&#8599;</span>
          </a>
          <a class="btn btn--light" href="assets/files/denson-capability-statement.pdf" target="_blank" rel="noopener">
            Capability statement <span class="arrow" aria-hidden="true">&darr;</span>
          </a>
        </div>
      </div>`;
    openModal(contentModal);
  }
  $("#openBio").addEventListener("click", openBio);

  function openWaitlist(topic) {
    contentBody.innerHTML = `
      <div class="content-modal__body">
        <p class="eyebrow">Coming soon</p>
        <h3 id="contentModalTitle">${escapeHtml(topic)}</h3>
        <p>Be the first to know when <strong>${escapeHtml(topic)}</strong> opens. Leave your name and email and we&rsquo;ll draft a quick note to Asia&rsquo;s team so you&rsquo;re on the list.</p>
        <form class="waitlist-form" id="waitlistForm">
          <div class="field">
            <label for="wl-name">Your name</label>
            <input id="wl-name" name="name" type="text" placeholder="Full name" required>
          </div>
          <div class="field">
            <label for="wl-email">Email</label>
            <input id="wl-email" name="email" type="email" placeholder="you@example.com" required>
          </div>
          <button class="btn btn--primary" type="submit">
            Notify me when it launches <span class="arrow" aria-hidden="true">&#8599;</span>
          </button>
          <p class="waitlist-note">Prefer to talk now? Call or text <a href="tel:+13132888051"><strong>(313) 288-8051</strong></a> or book a <a href="https://book.squareup.com/appointments/5da9f40b-98df-4eeb-9ae6-728fe8abad6c/location/DFAZTTCA293FX/services/TIIUCQWVITFM2TG46IZ62XVP" target="_blank" rel="noopener"><strong>1-on-1 coaching session</strong></a>.</p>
        </form>
      </div>`;
    const form = $("#waitlistForm", contentBody);
    form.addEventListener("submit", (e) => {
      e.preventDefault();
      const name = $("#wl-name", form).value.trim();
      const email = $("#wl-email", form).value.trim();
      if (!name || !/^\S+@\S+\.\S+$/.test(email)) {
        (!name ? $("#wl-name", form) : $("#wl-email", form)).focus();
        return;
      }
      const subject = `Waitlist: ${topic}`;
      const body = `Hi Asia's team,\n\nPlease add me to the early-access list for ${topic}.\n\nName: ${name}\nEmail: ${email}\n\nThank you!`;
      location.href =
        "mailto:info@dcsllc.pro?subject=" +
        encodeURIComponent(subject) +
        "&body=" +
        encodeURIComponent(body);
      form.innerHTML = `
        <div class="form-success">
          <div class="form-success__icon"><svg width="22" height="22" aria-hidden="true"><use href="#i-check"/></svg></div>
          <h4>Almost there!</h4>
          <p>Your email app opened with your request addressed to <strong>info@dcsllc.pro</strong>. Just hit send to join the list.</p>
        </div>`;
    });
    openModal(contentModal);
  }
  $$("[data-waitlist]").forEach((el) =>
    el.addEventListener("click", () => openWaitlist(el.dataset.waitlist))
  );

  /* Delegated actions inside modals */
  contentBody.addEventListener("click", (e) => {
    const plansBtn = e.target.closest("[data-send-plans]");
    if (plansBtn) {
      setProjectType(plansBtn.dataset.sendPlans);
      closeModal(contentModal, false);
      $("#contact").scrollIntoView({ behavior: reduceMotion ? "auto" : "smooth" });
      setTimeout(() => $("#q-name").focus({ preventScroll: true }), reduceMotion ? 0 : 500);
      return;
    }
    const closeLink = e.target.closest("[data-close-modal]");
    if (closeLink) closeModal(contentModal, false);
  });

  /* Pre-select project type from audience / CTA links */
  document.addEventListener("click", (e) => {
    const trigger = e.target.closest("[data-project-type]");
    if (trigger) setProjectType(trigger.dataset.projectType);
  });

  /* ---------------- Quote form: drag/drop + validation + submit ---------------- */
  const form = $("#quoteForm");
  const dropzone = $("#dropzone");
  const fileInput = $("#q-files");
  const fileList = $("#fileList");
  const formAlert = $("#formAlert");
  const submitBtn = $("#quoteSubmit");
  const messageField = $("#q-message");

  const MAX_FILE_SIZE = 25 * 1024 * 1024;
  const MAX_FILES = 8;
  const ALLOWED_EXT = ["pdf", "dwg", "dxf", "jpg", "jpeg", "png", "heic"];
  let selectedFiles = [];

  // Auto-growing textarea
  messageField.addEventListener("input", () => {
    messageField.style.height = "auto";
    messageField.style.height = Math.min(messageField.scrollHeight, 220) + "px";
  });

  const formatSize = (bytes) =>
    bytes >= 1048576
      ? (bytes / 1048576).toFixed(1) + " MB"
      : Math.max(1, Math.ceil(bytes / 1024)) + " KB";

  function showAlert(msg) {
    if (!msg) {
      formAlert.hidden = true;
      formAlert.textContent = "";
      return;
    }
    formAlert.textContent = msg;
    formAlert.hidden = false;
  }

  function renderFiles() {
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
        showAlert(`"${file.name}" is over 25 MB. Please attach a smaller file.`);
        continue;
      }
      const dupe = selectedFiles.some(
        (f) => f.name === file.name && f.size === file.size && f.lastModified === file.lastModified
      );
      if (!dupe) selectedFiles.push(file);
    }
    fileInput.value = "";
    renderFiles();
  }

  fileInput.addEventListener("change", () => addFiles(fileInput.files));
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
    const input = $(sel);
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
          <a class="btn btn--primary" href="${BOOKING_URL}" target="_blank" rel="noopener">
            Book a walkthrough online <span class="arrow" aria-hidden="true">&#8599;</span>
          </a>
          <a class="btn btn--light" href="tel:+13132888051">Call (313) 288-8051</a>
        </div>
      </div>`;
    $(".form-success", card).focus({ preventScroll: true });
  }

  function sendViaEmail() {
    const val = (id) => $(id).value.trim();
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
      "mailto:estimates@dcsllc.pro?subject=" +
      encodeURIComponent(`Estimate request: ${type} (${val("#q-name")})`) +
      "&body=" +
      encodeURIComponent(lines.join("\n"));
    window.location.href = mailto;

    const fileNote = selectedFiles.length
      ? `Please attach your ${selectedFiles.length} file${selectedFiles.length > 1 ? "s" : ""} in your email app and hit send.`
      : "Just hit send in your email app to finish.";
    renderSuccess(
      "Almost there.",
      `Your email app opened with your project details addressed to <strong>estimates@dcsllc.pro</strong>. ${fileNote} Asia&rsquo;s team replies within one business day.`
    );
  }

  form.addEventListener("submit", async (e) => {
    e.preventDefault();
    showAlert("");

    // Honeypot: silently ignore bots
    if ($("#q-website").value) return;

    const required = [$("#q-name"), $("#q-email"), $("#q-phone")];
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

    try {
      const data = new FormData(form);
      data.delete("blueprints");
      selectedFiles.forEach((f) => data.append("blueprints", f, f.name));

      const res = await fetch(QUOTE_ENDPOINT, {
        method: "POST",
        body: data,
        headers: { Accept: "application/json" }
      });
      if (res.ok) {
        const count = selectedFiles.length;
        renderSuccess(
          "Request received.",
          `${count ? `${count} file${count > 1 ? "s" : ""} uploaded. ` : ""}Thank you &mdash; Asia&rsquo;s team will review your project and reply within one business day.`
        );
        return;
      }
      if (res.status === 422) {
        showAlert("Please check your required fields and file types (up to 8 files, 25 MB each).");
      } else if (res.status === 404 || res.status === 405 || res.status === 501) {
        sendViaEmail();
        return;
      } else {
        showAlert("We couldn't send your request automatically. Please try again or email estimates@dcsllc.pro.");
      }
    } catch (err) {
      sendViaEmail();
      return;
    } finally {
      if (document.contains(submitBtn)) {
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalLabel;
      }
    }
  });

  /* ---------------- Footer year ---------------- */
  $("#footerYear").textContent = String(new Date().getFullYear());
})();
