# Denson Construction Services — Clean Modern Website

A fast, responsive, dependency-free rebuild of [densonconstructionservices.com](https://www.densonconstructionservices.com/) implementing the **Denson • Homepage redesign** Figma frame (`3004:2`), wired up with the real content, photos, booking links, press articles and capability statement from the live site.

## Quick start

No build step is required — it's plain HTML, CSS and vanilla JS.

```bash
# From this folder:
python3 -m http.server 3000
# Open http://localhost:3000
```

## File structure

```text
denson-modern/
├── index.html          # Semantic markup, SEO meta + GeneralContractor JSON-LD
├── styles.css          # Design tokens, layout, responsive breakpoints, modals
├── app.js              # Menu, scrollspy, galleries, service/bio/waitlist modals, quote form
├── projects.js         # Real Before / During / After photo data for 4 Detroit projects
└── assets/
    ├── fonts/          # Self-hosted Inter variable font (woff2) — works offline
    ├── img/            # Optimized WebP photos, transparent WebP logo, press logos, favicons
    │   └── work/       # 59 project gallery photos (Balfour, Glastonbury, Morrell, Harrison)
    └── files/          # Denson capability statement (PDF)
```

## What's interactive

- **Sticky header + scrollspy** and an accessible **mobile drawer menu** (Escape / focus trap).
- **Project lightbox galleries** for Balfour St., Glastonbury Rd., Morrell St. and Harrison St. with **All / Before / During / After** filters, thumbnail strip and arrow-key navigation.
- **7 clickable service cards** opening detail modals with photos and CTAs ("Schedule an estimate" → Square booking; "Send plans for review" → pre-selects the matching project type in the quote form).
- **Audience rows** ("Real estate investors", "Government & VA projects", etc.) pre-select the matching project type in the contact form.
- **"More about Asia"** modal with her full bio, plus downloadable **capability statement PDF**.
- **"Coming soon" items** (off-market deals, wholesale & fix-and-flip, Energy Efficiency Academy) open an early-access notify flow addressed to `info@dcsllc.pro`.
- **Blueprint quote form** with drag-and-drop upload, file type/size checks (PDF, DWG, DXF, JPG, PNG, HEIC · max 25 MB each · up to 8 files), inline validation, honeypot spam protection and an auto-growing message box.

## Quote form backend

The form works out of the box in two modes:

1. **On `densonconstructionservices.com`** — automatically posts `multipart/form-data` to the site's existing `/api/quote` endpoint (fields: `name`, `company`, `email`, `phone`, `type`, `address`, `message`, `website` honeypot, and repeated `blueprints` files).
2. **Anywhere else (static hosting / preview)** — opens a pre-filled email to `estimates@dcsllc.pro` with all project details and a reminder to attach the selected blueprints.

To use a hosted form backend (e.g. Formspree, Basin, Cloudflare Worker) on another domain, add this before `app.js` in `index.html`:

```html
<script>window.DCS_QUOTE_ENDPOINT = "https://formspree.io/f/YOUR_FORM_ID";</script>
```

## Design tokens (from Figma)

| Token | Value |
| --- | --- |
| Accent / CTA | `#C91668` (hover `#AD1157`) |
| Warm section background | `#F7F6F4` |
| Dark section / footer | `#202020` |
| Soft pink card ("Learn with Asia") | `#F9EAF0` |
| Step numbers on dark | `#F4B9D2` |
| Body text | `#333333` |
| Font | Inter (400 / 500 / 600 / 700) |
| Content container | `1440px` max, `72px` desktop side padding |
| Section spacing | `88px` vertical on desktop (fluid on smaller screens) |

## Deploying

Upload the contents of this folder to any static host — **Netlify** (drag & drop), **Cloudflare Pages**, **Vercel**, **GitHub Pages**, or standard cPanel/Apache/Nginx hosting. No environment variables or build commands are needed.
