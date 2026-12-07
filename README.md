# Denson Construction Services — WordPress Theme

A fast, dependency-free custom WordPress theme converting the **Denson Construction Services** Figma redesign (`3004:2`) into a fully manageable WordPress website — with zero required third-party plugins (no Elementor, no ACF Pro, no form plugins needed).

## Features

- **100% visual & interactive parity** with the original redesign:
  - Self-hosted Inter variable font (`woff2`), zero external font requests.
  - Sticky header with scrollspy, admin-bar offset, and accessible mobile drawer menu (Escape key + focus trap).
  - Interactive project lightbox galleries (**All / Before / During / After / Framing / Exterior / Finished** filters, thumbnail strip, keyboard arrow navigation) pre-loaded with all **59 real Detroit project photos** across Balfour St., Glastonbury Rd., Morrell St., and Harrison St.
  - Clickable service cards opening rich detail modals + pre-selecting the matching project type in the estimate form.
  - Audience rows pre-selecting project types in the quote form.
  - Full founder bio modal + downloadable capability statement PDF.
  - "Coming soon" early-access waitlist modal.
  - Blueprint drag-and-drop quote form (PDF, DWG, DXF, JPG, PNG, HEIC · up to 8 files · 25 MB each).
- **Native Custom Post Types (no plugins required)**:
  - **Services (`dcs_service`)** — Featured (top 3 photo cards) & compact (bottom 4 numbered cards), with dedicated SEO pages at `/services/` and `/services/{slug}/`.
  - **Projects (`dcs_project`)** — Built-in Media Library **Gallery Manager** with stage labels and reordering, plus dedicated SEO pages at `/projects/` and `/projects/{slug}/`.
  - **Press & Media (`dcs_press`)** — Manage press article logo cards and YouTube playlist cards.
  - **Quote Requests (`dcs_quote`)** — Private WP Admin inbox with unread count badge, status workflow (`New / Reviewed / Quoted / Booked / Archived`), internal team notes, secure authenticated blueprint downloads, and **CSV export**.
  - **Waitlist Signups (`dcs_waitlist`)** — Private WP Admin subscriber list grouped by topic with **CSV export**.
- **Automatic one-time content seeder** — On activation, populates all 7 services, 4 Detroit projects (with all 59 photos), and 5 press/video items automatically. Restore missing defaults any time under **Appearance → Denson Setup**.
- **Full WordPress Customizer panel (`Appearance → Customize → Denson Theme Settings`)** — Edit every headline, paragraph, phone/email, Square booking URL, hero image, founder bio, certification pills, Invest & Learn rows, form options, footer text, and SEO metadata live.
- **Native WordPress REST API backend**:
  - `POST /wp-json/dcs/v1/quote` — Nonce-protected (with auto-refresh via `GET /wp-json/dcs/v1/nonce` for cached pages), honeypot + per-IP rate limiting, MIME/extension validation, protected storage under `wp-content/uploads/dcs-blueprints/` (`.htaccess` + `index.php` denied), WP Admin record, and `wp_mail()` notification to `estimates@dcsllc.pro`.
  - `POST /wp-json/dcs/v1/waitlist` — Stores signups in WP Admin and notifies `info@dcsllc.pro`. Falls back gracefully to `mailto:` if unreachable.
- **Gutenberg / Block Editor support (`theme.json` v3)** — Registers Denson's Figma color palette, Inter typography, and wide/full container sizes for inner pages and blog posts (`page.php`, `single.php`, `index.php`, `search.php`, `404.php`).
- **SEO & Schema.org** — Dynamic `GeneralContractor` JSON-LD, Open Graph, Twitter Card, and meta descriptions; automatically yields meta tags when Yoast SEO, Rank Math, AIOSEO, or SEOPress is installed.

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
