# Denson Construction Services — WordPress Theme (v1.8.0)

A fast, dependency-free flagship WordPress theme for **Denson Construction Services, LLC** — Detroit's woman-owned, engineer-led general contractor (`densonconstructionservices.com`). Built directly for WordPress 6.2–7.1 with zero required third-party plugins (no Elementor, no ACF Pro, no form plugins needed).

## Current state and end-to-end audit

The latest homepage uses a steady photographic hero (opacity-only crossfades), three featured services plus four compact service links, a before/after-first portfolio and one optional project photo film. The older blueprint animation and duplicated film are no longer rendered on the homepage. Earlier revision notes below are historical, not the current layout.

The audit fixed malformed saved accessibility preferences, live OS reduced-motion handling, keyboard tab navigation, duplicate in-flight form requests, secondary-button contrast on project pages, partial-upload cleanup, and custom social-image metadata. See `docs/QA-AUDIT.md` for scope, tests and deployment limitations. Browser and isolated PHP regression sources are included under `scripts/audit-site.cjs` and `tests/` (excluded from packaged themes).

### Earlier revision: supplied logo and responsive verification 1.8.0

- Added the supplied Denson brand artwork: a compact cropped house mark beside the accessible header wordmark, the complete artwork in the footer, and matching favicon/touch-icon derivatives.
- Preserved the original JPEG at `assets/img/denson-brand-original.jpg`; optimized WebP versions avoid downloading the full-resolution artwork in the header.
- WordPress Site Identity custom-logo overrides remain supported for both placements.
- Increased the mobile-drawer breakpoint to 1100px to prevent branding/navigation crowding; adjusted small-screen logo sizing, hero metadata spacing and media containment.
- **210 responsive viewport checks** passed: 14 routes at 320, 360, 390, 430, 540, 640, 768, 820, 980, 1024, 1100, 1101, 1280, 1440 and 1920px. Checked document overflow, header collisions and logo loading. Also checked drawer use in phone portrait and landscape.
- Re-ran the 93-assertion route/interaction suite. No captured JavaScript exceptions. Updated the actual-browser theme screenshot.

### Previous revision: modern editorial retouch 1.7.0

- Replaced the dark, text-over-image hero with a bright two-column composition: readable typography, an italic editorial accent, pill CTAs and a separate architectural photo panel with a curved corner.
- Simplified the hero's image controls into light controls and a compact project-information panel; preserved pause, keyboard use, galleries and Customizer image positioning.
- Retouched desktop navigation, business pathway cards, service cards, media corners and the inquiry card for a consistent modern feel.
- Kept both original motion films and their accessibility/performance behaviour.
- Re-ran the 93-assertion browser suite across 14 routes at four widths, plus actual video playback, reduced-motion, 44px carousel-control and no-JavaScript link checks. Refreshed the actual-browser theme screenshot.

### Previous revision: original local motion films 1.6.0

Historical implementation (subsequently simplified): two original silent MP4 assets were embedded in the homepage:

- **Detroit project photo film**: 12 seconds, 1280×720, approximately 1.17 MB; real project photographs with slow camera movement and gentle fades. Starts on click in the portfolio section. This is clearly labeled a photo film, not live-action footage.
- **Blueprint build animation**: 8 seconds, 960×540, approximately 57 KB; an original house-line illustration in the process section. Clearly labeled a concept, not client construction drawings.
- Poster images, native player controls, explicit play/pause buttons, off-screen pausing and accessibility-stop support. Reduced motion or `saveData` prevents automatic blueprint playback. No sound tracks or external video services.
- All video assets are self-hosted under `assets/video/`, with `preload="none"`. The optional rendering source is `scripts/render-motion.cjs`; it uses development-only `sharp` and `@ffmpeg-installer/linux-x64` packages, never browser dependencies. Render with `NODE_PATH=/path/to/media/node_modules node scripts/render-motion.cjs`. Production hosting should serve `.mp4` as `video/mp4` and support byte-range requests.
- Re-ran 93 browser regression assertions across 14 routes, plus real MP4 decode, play/pause, reduced-motion, visibility and accessibility-stop checks.

### Previous visual and usability refinements

- A cinematic, real-project hero with a dark readability gradient, larger type and a clear **Start your project** action. On phones, the text and imagery stack naturally rather than covering each other.
- A larger asymmetric project mosaic and restrained image-hover motion, with reduced-motion support preserved.
- Carousel buttons are at least **44 × 44 px**, checked at 320, 390, 768 and 1440 px; keyboard focus is visibly outlined.
- Homepage service/project cards are real links: JavaScript enhances them into lightboxes, while standard navigation and modifier-clicks remain available. With JavaScript disabled, reveal content stays visible, quick navigation is provided, and the inquiry area offers direct email instead of a nonfunctional form.
- The default Balfour cover now shows the finished living room. Existing installations retain their chosen cover; change it in Projects if desired. The local preview was synchronized to the new default.
- **93 browser regression assertions passed across 14 routes**, plus explicit touch-target and JavaScript-disabled navigation checks.
- `screenshot.png` is an actual browser capture of the latest opening.

Source audit and presentation guidance: [docs/SITE-AUDIT.md](docs/SITE-AUDIT.md), [docs/CLIENT-PRESENTATION.md](docs/CLIENT-PRESENTATION.md).

## Features

- **Editorial motion & video-style showcases** (GPU-composited, respecting `prefers-reduced-motion` and the built-in **Stop animations** toggle):
  - **Animated Detroit Build Reel (Hero)** — Ken Burns crossfade showcase cycling through 4 real Detroit chapters (Harrison St. finished build, Glastonbury Rd. open-concept kitchen/living, Morrell St. bath transformation, Harrison St. ZIP System envelope) with segmented progress bar, Play/Pause/Prev/Next controls, and live project gallery link. Slide 1 honors any Customizer hero photo override.
  - **Interactive Before & After Comparison Slider** — Draggable, keyboard-accessible (`<input type="range">`) comparison across **3 matched-angle real Detroit renovations** (Morrell St. Bathroom, Glastonbury Rd. Living Room, Balfour St. Fireplace) with one-click **Auto-compare** sweep and automatic first-view teaser wipe.
  - **Harrison St. / North Corktown SIP Spotlight** — 3-stage ground-up progression strip (`Framing → ZIP Envelope → Finished`) linking directly into the 17-photo gallery.
  - **Animated Stat Counters & Credentials Marquee** — Count-up KPIs (`16+` yrs, `150+` Detroit renovations, `$2M+` liability) paired with a pause-on-hover scrolling marquee of 12 verified licenses and certifications.
  - **Live Process Build Progress Meter (`03 / Process`)** — Interactive `25% → 100%` timeline synchronized with scroll, hover, focus, and click plus milestone deliverable chips.
  - **YouTube Video Cinema Lightbox** — Lazy-loaded privacy-enhanced (`youtube-nocookie.com`) video modal for Asia's podcast interviews and short-clip playlists, plus direct YouTube links.
  - **Reading Progress Hairline & Staggered Scroll Reveals** — Subtle 2px scroll bar and cascading grid reveals.
- **Verified Denson business data (from live site & Capability Statement PDF)**:
  - `16+` years (est. Dec 2010), `150+` Detroit renovations, Metro Detroit service area (Detroit and Wayne, Oakland, Macomb counties).
  - Third-generation builder roots, `"Spirit of Excellence"` motto, Jackson State '06 / EMU '12 honors, DAPCEP/SWE/CMAA/DYP/NAPW affiliations, and skilled-trades apprenticeship mission.
  - **Procurement & NAICS Codes Drawer** — All **8 official NAICS codes** (`236115`, `236118`, `236220`, `238220`, `238310`, `238910`, `238990`, `541611`) with one-click copy-to-clipboard for license `#2102203572` and every code, plus downloadable Capability Statement PDF.
  - **Full 11-item Press & Awards Roster** — 3 flagship logo cards (*Crain's Detroit*, *WDET 101.9 FM*, *NEIdeas 2018*) plus 8 verified award/press mentions (*Detroit Hustle Awards*, *Pro Remodeler Forty Under 40*, *Yahoo Finance*, *Voyage Michigan* 2022 & Jan 2026, *CanvasRebel*, *LinkedIn News*, *wikiHow*) + 2 YouTube playlists (13 total seeded items).
  - **08 / Common Questions (FAQ) Accordion** — 8 verified Q&As covering renovations, out-of-state/international investors, licensing/bonding, walkthrough estimates, FHA 203(k) & Section 8 / HUD HQS compliance, service areas, and permits — paired with `FAQPage` JSON-LD schema.
  - **Direct Call & SMS (`sms:+13132888051`), Mobile Sticky Action Bar & Floating Accessibility Toolbar** (*Larger text*, *High contrast*, *Stop animations*, *Readable spacing*, *Reset*, persisted in `localStorage`).
- **Core interactions & assets**:
  - Self-hosted Inter variable font (`woff2`), zero external font requests.
  - Interactive project lightbox galleries (**All / Before / During / After / Framing / Exterior / Finished** filters, thumbnail strip, keyboard arrow navigation) pre-loaded with all **59 real Detroit project photos**.
  - Clickable service cards opening detail modals + pre-selecting the matching project type in the estimate form.
  - Blueprint drag-and-drop quote form (PDF, DWG, DXF, JPG, PNG, HEIC · up to 8 files · 25 MB each) and "Coming soon" early-access waitlist modal.
- **Native Custom Post Types (no plugins required)**:
  - **Services (`dcs_service`)** — Featured (top 3 photo cards) & compact (bottom 4 numbered cards), with dedicated SEO pages at `/services/` and `/services/{slug}/`.
  - **Projects (`dcs_project`)** — Built-in Media Library **Gallery Manager** with stage labels and reordering, plus dedicated SEO pages at `/projects/` and `/projects/{slug}/`.
  - **Press & Media (`dcs_press`)** — Manage Featured Press logo cards (`article`), Award / Press Mention roster rows (`mention`), and YouTube playlist cards (`video`).
  - **Quote Requests (`dcs_quote`)** — Private WP Admin inbox with unread count badge, status workflow (`New / Reviewed / Quoted / Booked / Archived`), internal team notes, secure authenticated blueprint downloads, and **CSV export**.
  - **Waitlist Signups (`dcs_waitlist`)** — Private WP Admin subscriber list grouped by topic with **CSV export**.
- **Automatic one-time content seeder** — On activation, populates all 7 services, 4 Detroit projects (with all 59 photos), and 13 press/award/video items automatically. Restore missing defaults any time under **Appearance → Denson Setup**.
- **Full WordPress Customizer panel (`Appearance → Customize → Denson Theme Settings`)** — 12 sections letting owners toggle/edit the Build Reel, marquee, Before/After slider, process deliverables, NAICS codes, FAQ overrides, Invest & Learn descriptions, phone/SMS/email, Square booking URLs, founder bio, accessibility widget, mobile bar, and SEO metadata live.
- **Native WordPress REST API backend**:
  - `POST /wp-json/dcs/v1/quote` — Nonce-protected (with auto-refresh via `GET /wp-json/dcs/v1/nonce` for cached pages), honeypot + per-IP rate limiting, MIME/extension validation, protected storage under `wp-content/uploads/dcs-blueprints/` (`.htaccess` + `index.php` denied), WP Admin record, and `wp_mail()` notification to `estimates@dcsllc.pro`.
  - `POST /wp-json/dcs/v1/waitlist` — Stores signups in WP Admin and notifies `info@dcsllc.pro`. Falls back gracefully to `mailto:` if unreachable.
- **Gutenberg / Block Editor support (`theme.json` v3)** — Registers Denson's color palette, Inter typography, and wide/full container sizes for inner pages and blog posts (`page.php`, `single.php`, `index.php`, `search.php`, `404.php`).
- **SEO & Schema.org** — Dynamic `GeneralContractor` JSON-LD (with `foundingDate`, 8 `naics` codes, Metro Detroit `areaServed`, awards, alumni, 6 `sameAs` social profiles) + `FAQPage` JSON-LD, Open Graph, Twitter Card, and meta descriptions; automatically yields meta tags when Yoast SEO, Rank Math, AIOSEO, or SEOPress is installed.

## Installation

### Option 1 — Upload Theme ZIP in WordPress Admin (Easiest)

1. Either download the repository ZIP from GitHub (**Code → Download ZIP**) or build a clean production ZIP:
   ```bash
   ./scripts/package-theme.sh
   ```
2. In WordPress Admin go to **Appearance → Themes → Add New Theme → Upload Theme**.
3. Upload the `.zip` file and click **Install Now → Activate**.
4. The theme automatically seeds all default Services, Projects, and Press items and flushes permalinks.

> **Note:** `front-page.php` renders the full Denson homepage automatically whether **Settings → Reading** is set to *Your latest posts* or *A static page*.

### Option 2 — Local Development with Docker

```bash
docker compose up -d
# Open http://localhost:8080 and complete the WordPress 1-minute install,
# then activate "Denson Construction Services" under Appearance → Themes.
```

### Option 3 — Deploy via SFTP / Git

Place the repository contents inside:

```text
wp-content/themes/denson-construction/
```

Then activate it in **Appearance → Themes** (or via WP-CLI: `wp theme activate denson-construction`).

## Email Delivery Note

Quote and waitlist notifications are sent with WordPress's built-in `wp_mail()` function (in addition to always saving directly in **Quote Requests** and **Waitlist Signups** inside WP Admin). On production hosts, install a lightweight SMTP plugin (such as **WP Mail SMTP** or **FluentSMTP**) configured for `dcsllc.pro` to ensure reliable inbox delivery.

To use an external form backend instead (e.g. Formspree, Basin, or a custom `/api/quote` endpoint), paste its URL into **Appearance → Customize → Denson Theme Settings → 08 / Contact & Quote Form → External Form Endpoint Override**.

## File Structure

```text
denson-construction/
├── style.css                   # WordPress theme header metadata
├── theme.json                  # Block editor tokens (colors, Inter font, layout widths)
├── functions.php               # Theme bootstrap
├── screenshot.png              # WP Admin theme thumbnail (1200×900)
├── header.php / footer.php     # Global header, mobile drawer, 4-col footer, modals
├── front-page.php              # Full modular homepage
├── index.php                   # Blog archive / fallback template
├── page.php / single.php       # Standard pages & blog posts
├── single-dcs_project.php      # Dedicated SEO project gallery page (/projects/{slug}/)
├── archive-dcs_project.php     # Projects portfolio archive (/projects/)
├── single-dcs_service.php      # Dedicated SEO service page (/services/{slug}/)
├── archive-dcs_service.php     # Services archive (/services/)
├── search.php / 404.php        # Search results & 404 page
├── comments.php                # Styled blog comments
├── inc/
│   ├── defaults.php            # Default options & seeded dataset (59 real photos)
│   ├── helpers.php             # Data loaders, URL/anchor helpers, menu fallbacks
│   ├── setup.php               # Theme supports, nav menus, image sizes, nav walker
│   ├── enqueue.php             # Assets, font/LCP preloads, window.DCS_CONFIG bridge
│   ├── seo.php                 # Meta/OG tags & GeneralContractor JSON-LD schema
│   ├── cpt.php                 # CPTs, meta boxes, columns, CSV export, file download
│   ├── seeder.php              # Auto-seeder, Appearance → Denson Setup, dashboard widget
│   ├── customizer.php          # Full Denson Theme Settings Customizer panel
│   └── rest-api.php            # /wp-json/dcs/v1/{nonce,quote,waitlist} endpoints
├── template-parts/
│   ├── svg-sprite.php          # Inline SVG icon symbols
│   ├── modals.php              # Lightbox gallery & service/bio/waitlist modals
│   └── section-*.php           # All 10 homepage sections (hero → contact)
├── assets/
│   ├── css/main.css            # Design system + WordPress inner/block styles
│   ├── css/admin.css           # WP Admin meta box & lead inbox styles
│   ├── js/app.js               # Vanilla JS interactions + WP REST form integration
│   ├── js/admin-gallery.js     # WP Media Library multi-photo gallery manager
│   ├── fonts/                  # Self-hosted Inter variable font (woff2)
│   ├── img/                    # Optimized WebP photos, logo, press logos, 59 work photos
│   └── files/                  # Capability statement PDF
├── docker-compose.yml          # Optional 1-command local WordPress + MariaDB environment
└── scripts/package-theme.sh    # Builds a clean denson-construction.zip for WP upload
```

## Design Tokens

| Token | Value |
| --- | --- |
| Accent / CTA | `#C91668` (hover `#AD1157`) |
| Warm section background | `#F7F6F4` |
| Dark section / footer | `#202020` |
| Soft pink card ("Learn with Asia") | `#F9EAF0` |
| Step numbers on dark | `#F4B9D2` |
| Body text | `#333333` |
| Font | Inter (variable 100–900, self-hosted) |
| Content container | `1440px` max, `72px` desktop side padding |
| Section spacing | `88px` vertical on desktop |
