# Denson website re-audit and revision notes

Reviewed: December 7, 2026. Theme revision: **1.3.0**.

## Scope and limitations
The public robots file points to a sitemap containing the homepage only. The main website is presented as one long page, with service overlays, galleries, founder content and anchored sections rather than separate indexed service pages. Reviewed the full extracted homepage in all three content chunks, the capability statement, and the key linked commercial destinations below. This is not a claim that undiscoverable URLs, every external press article, social profile or checkout screen were exhaustively audited. Live-source review used page-content extraction; rendered desktop/mobile browser checks below apply to the local WordPress proposal.

### Sources reviewed
- https://www.densonconstructionservices.com/ — all sections, service descriptions, portfolio, education links, process, audiences, founder biography, press, certifications, contact and upload form.
- https://www.densonconstructionservices.com/robots.txt
- https://www.densonconstructionservices.com/sitemap.xml
- https://www.densonconstructionservices.com/files/denson-construction-services-capability-statement.pdf — competencies, experience, license, NAICS and contact details.
- https://square.site/book/DFAZTTCA293FX/denson-construction-services-llc-detroit-mi — full four-chunk booking catalog, including paid estimates, consultations, mentorship and property tours. Prices and terms vary; they are intentionally not duplicated in the theme.
- https://detroitcashflowblueprint.com/ — training landing page. Investment-income promises on the external landing page were not adopted as guarantees in the theme.
- https://densonconstrserv.gumroad.com/ — storefront reachable; extraction returned imagery and the company title but not enough product text to validate current prices or availability.

## Top-to-bottom findings and response
| Area | What to preserve | Revision / rationale |
| --- | --- | --- |
| Brand and opening | Signature tagline, Detroit identity, real Harrison photography | Keep the editorial opening; make plan review the primary action and booking a separate route. |
| Credibility | Builder license, insurance, public recognition | Preserve credentials; surface press recognition earlier without inventing customer endorsements. Certifications are client-supplied claims, not independently re-certified by this audit. |
| Business model | Build / Invest / Learn | Add three distinct entry cards so construction inquiries and educational interests do not compete in an undifferentiated service list. |
| Services | All seven service categories | Link to the full service archive; add a service-detail planning sidebar and explicit next steps. |
| Portfolio | Actual before/during/after photos across four projects | Upgrade all project detail pages with a cover, factual metadata, journal heading, stage filtering and related-project links. Link the archive from the homepage. |
| Process | Scope, walkthrough, construction, closeout | Retain the four-step presentation; keep the new service sidebar consistent with this journey. |
| Audiences | Investors, public sector, multifamily, community partners | Keep audience inquiry pre-selection; add direct investor selection from the new business gateway. |
| Founder | Asia's biography, engineering education, community focus | Preserve founder prominence rather than replace it with generic agency copy. |
| Invest and Learn | Existing booking, courses and ebook destinations | Keep current links; distinguish coming-soon offers. Do not suggest available property inventory or guaranteed returns. |
| Press and video | Source links and actual publications | Fix mobile press-card overflow found in rendered browser testing. |
| Procurement | Capability PDF and NAICS | Retain downloads/copy interactions; soften the unsupported implication of independently verified active qualifications. |
| FAQ | Practical answers | Clarify paid appointments; correct wording that treated Detroit as a fourth county. Avoid implying a professional-engineering firm license from the founder's engineering education. |
| Contact | Plans, photos, phone, SMS, existing Square workflow | Explain that files are optional, state paid appointment terms, and keep inquiry details separate from booking checkout. |

## Rendered browser verification
Chromium/Playwright checks against the running WordPress preview:
- **14 routes**: homepage, two archives, all four project pages and all seven service pages.
- Each returned HTTP 200 and had one H1.
- Checked horizontal overflow at **320, 390, 768 and 1440 px** on every route.
- Mobile navigation open/close, investor project-type selection, service-modal opening, gallery open/close and stage filtering passed.
- Project pages link to the other three projects.
- **93 assertions passed**, with no captured JavaScript page exceptions.
- Visual review caught and corrected inherited dark text on the dark investor card, as well as press-card overflow. Final browser captures were refreshed after the corrections.
- PHP 8.3 parsed all **37 PHP files**; both JavaScript files passed `node --check`; `theme.json` parsed successfully.

These checks are not a substitute for assistive-technology testing, every-browser testing, production email verification or a formal accessibility certification. The sandbox's existing WordPress update check logs a network warning because WordPress.org is unreachable; no theme fatal error was observed.

## Before a client launch
- Confirm current certification/insurance status and approve every business claim.
- Approve privacy/retention wording and file-upload handling with the client.
- Configure and verify real email delivery; the sandbox deliberately logs mail instead of sending it.
- Test inquiry submission and attachments on the production host, backups and protected upload access.
- Confirm service area, appointment policies, response-time promises and course availability.
- Preserve original anchor links or provide redirects as needed; submit the new sitemap after deployment.
- Add consent-appropriate analytics before measuring inquiry conversion. No increase in sales or conversion is guaranteed.

## Follow-up visual revision — 1.4.0

Re-read all three chunks of the live homepage on December 7, 2026. The visible business content remains consistent with the prior audit. This pass focuses on presentation, not newly asserted business facts:

- Centered editorial hero and wide panoramic project reel replace the split hero.
- Quieter surfaces, lighter card treatment and cleaner typography throughout.
- Default scrolling credentials marquee disabled, with the Customizer option preserved.
- Real project evidence precedes the longer service catalog.
- 93 browser assertions passed again across the same 14 routes and four viewport widths. Confirmed the new stylesheet loads, no missing local anchor targets and no local HTTP asset failures during the homepage check.
- Visually inspected desktop hero, mobile hero and business pathways. Rebuilt and integrity-tested the theme ZIP.

These revisions are local until committed and pushed; they do not change the client's deployed website.

## Cinematic usability revision — 1.5.0

This pass changes visual presentation and progressive enhancement, not the business's claims. The hero now integrates real project imagery with a dark gradient and readable white/pink typography; mobile separates the story and photograph. A large-plus-two project mosaic gives the portfolio stronger visual weight.

Usability safeguards: 44px carousel controls at four tested widths, clear focus outlines, reduced-motion handling, real service/project link destinations with modifier-click support, visible no-JavaScript content, fallback navigation and direct-email inquiry fallback. The Balfour default cover was changed from the boarded exterior to the completed living room; the local preview's existing fallback metadata was synchronized without overriding other installations' selections.

Re-ran the 93-assertion Chromium route/interaction suite. Additional browser checks confirmed control dimensions and service/project navigation with JavaScript disabled. Visually reviewed the desktop hero, mobile opening and project mosaic. This is still not a formal accessibility audit or a guarantee of client acceptance.

## Original motion assets — 1.6.0

Added a 12-second photo film (four real Denson project photographs, with slow zoom and fades) in the portfolio and an 8-second original blueprint illustration in the process section. The photo film is not represented as live-action footage; the blueprint is explicitly not a drawing of a client property. Assets are H.264 MP4 with static WebP posters, locally hosted with no audio or external embeds. Combined MP4 payload is approximately 1.23 MB, only fetched when playback is needed.

The portfolio film is click-to-play. Only the small blueprint animation is eligible for in-view autoplay, and only without reduced-motion, data-saving or global stop-motion preferences. Native controls and visible play/pause buttons remain available; leaving the viewport or hiding the document pauses playback. JavaScript-disabled browsers retain native players and posters.

Verification: all 38 PHP files parse; 93 browser regression assertions pass; dedicated browser checks confirm H.264 decoding, explicit play/pause, reduced-motion suppression, in-view blueprint playback, global stop-motion disabling and off-screen pause. No captured page exceptions in the dedicated motion test. Rendering sources are retained in scripts, but build tools and temporary frames are not packaged.

## Modern hero replacement — 1.7.0

In response to review feedback, replaced the dark overlay hero with a bright split layout. A separate photograph panel and a magenta italic serif headline accent provide contrast without obstructing project imagery. The headline and contact actions remain HTML, the chosen WordPress hero image/object positioning is preserved, and all carousel controls remain at least 44px at the four tested widths.

Supporting retouch: pill-style desktop navigation, rounded pathway/service cards and refined inquiry/media surfaces. The two motion films remain unchanged. Re-ran 93 route/viewport/interaction assertions, the dedicated video playback/preference tests and no-JavaScript navigation/touch-target checks; visually inspected the desktop/mobile hero and pathway cards. Updated the browser-captured screenshot. Changes remain local pending GitHub push instructions.

## Supplied logo and responsive verification — 1.8.0

Used the user-supplied JPEG as brand source, preserved without modification in assets/img/denson-brand-original.jpg. The header derivative crops the house mark to stay legible beside the company name; the footer shows the complete supplied artwork, including its tagline/contact strip. Generated matching favicon/touch-icon assets. No AI-generated replacement or traced redesign was used. Existing WordPress custom-logo selections retain precedence.

Added responsive brand sizing, earlier mobile navigation (1100px), long-content/media containment and small-screen hero-info spacing. Browser matrix: 14 routes × 15 viewport widths (320–1920px) = 210 checks of horizontal overflow, brand/control collision and logo loading; zero failures. Drawer use also checked at 390×844 and 844×390. Re-ran the 93-assertion route/interaction suite. Visually inspected the mobile header and full footer artwork. These checks do not represent exhaustive device/browser or assistive-technology certification.

## Animated hero refinement

- Replaced the homepage photo carousel with an original inline SVG architectural build scene: drawn outlines, assembling walls/roof, warm window lighting, and moving crane trolley.
- The scene is explicitly labeled conceptual and uses no external animation library, hero image, video download, or client-project claims.
- Added a local pause/play button; OS reduced motion and the global accessibility stop-motion setting show the fully assembled static illustration. Animation also pauses offscreen and while the page is hidden.
- Retained editable hero text, project-start actions, booking link, license and service-area details. Removed the now-unused homepage image preload.
- Local validation: 26 focused browser assertions across 320, 390, 768, 900, 1024, 1440 and 1920px; no horizontal overflow or JavaScript exceptions; pause/resume and both motion preferences passed. All 39 PHP files parsed successfully; motion JavaScript syntax passed.
- The legacy carousel customization data remains available for compatibility, but no longer controls the homepage hero visual.

### Hero animation choreography refinement
- Extended the loop to 18 seconds with coordinated blueprint tracing, structural framing, enclosure, roof placement, and warm window lighting; the finished scene holds before a soft reset.
- Added a scanning plane and synchronized Plan / Build / Finish progress track. Retained all pause, visibility, and motion-preference controls.
- Revalidated the 26 hero browser checks and 39 PHP files. Additional browser assertions seek the actual CSS animations to verify blueprint, framing, completed-home, and reduced-motion states.


## Current-site media and motion treatment (latest)

- Removed the rejected external stock-video integration and unused vector hero partial.
- Restored the native four-project hero reel with local Denson photography and its existing pause, navigation and project-gallery controls.
- Expanded image-led cards to all seven services, using the bundled current-site service photographs. Recreated the current site's dimensional card turn with CSS; keyboard focus also exposes the reverse, while touch retains direct service access. Reduced motion and the global stop-animation preference disable the turn.
- Recreated the large DCS image-mask section seen in the client's screen recording. It uses the existing self-hosted Denson project photo film with pause/play—not a claimed live construction recording.
- Retained the current site's existing YouTube interview/clip integrations. No downloadable live-action MP4 was identified in the fetched current-page content; none was invented or extracted from YouTube.
- Media provenance and scope: `docs/CURRENT-SITE-MEDIA.md`.
- Validation: 93 route/interaction assertions and 18 focused motion/media checks passed; zero JavaScript exceptions. Seven responsive widths (320–1920px), service modal after card turn, hero navigation/pause, DCS playback/pause, and reduced-motion behavior verified. All 38 PHP files parsed; JavaScript syntax and whitespace checks passed.

## Independent visual direction (latest; supersedes current-site styling above)

- Kept Denson's real local imagery and working carousel/gallery controls, but replaced the previous split hero with an immersive inset photographic hero, high-contrast copy, dark playback controls and a compact project card.
- Introduced warm paper surfaces, restrained square-rounded actions, clean sans-serif headlines, simplified navigation and divided editorial pathway columns.
- Removed rotating service-card reverse markup and styles; all seven services retain clear image-led cards, subtle zoom/lift interactions and existing detail links/modals. The final management card is a horizontal feature on desktop.
- Replaced the oversized masked DCS wordmark with a two-column project-film feature. It remains explicitly described as an edited photo film, not live-action footage.
- Mobile separates hero copy from the media for legibility; motion preferences and controls remain supported.
- Validation: 93 existing browser assertions plus 33 focused new-UI assertions passed across ten widths (320–1920px), including mobile gallery access. Zero JavaScript exceptions. All 38 PHP files parsed; whitespace checks passed. Theme screenshot refreshed.

## Steady slider and high-density display exports

- Removed the hero's Ken Burns scale/translation keyframes and JavaScript animation restarts. Slides now remain geometrically still and change by opacity crossfade only. Hero media entrance also fades without zoom/translation.
- Added responsive `srcset` selection for original-size images and gently sharpened 2x WebP display exports (2400px Harrison hero; 3200px other hero slides), keeping the source files unchanged. WordPress-uploaded hero imagery uses its attachment srcset.
- Important: these are Lanczos-resampled display exports, **not recovered native high-resolution originals or new photographic detail**. The source hero is 1200×630; remaining hero slides are 1600px wide. Native higher-detail originals must be supplied to improve genuine scene detail further.
- Reproducible export script: `scripts/prepare-hero-images.cjs` (requires sharp via NODE_PATH). Exports total approximately 2.8 MB and browsers select according to viewport/pixel density.
- Validation: 15 focused checks confirm stationary transforms/bounds, no image animation, high-density source selection, loaded slides and mobile containment; all 93 existing site assertions passed, zero JavaScript exceptions. All 38 PHP files parsed; JS syntax/whitespace checks passed. Screenshot refreshed.

## Homepage cleanup and visual hierarchy

- Re-fetched the current live homepage on 2026-12-07 and used its services, project imagery and business routes as content references, not a layout to copy.
- Shortened the desktop hero, tightened typography/spacing and replaced the repeated renovation-count badge with a small project-gallery prompt. Steady crossfades and high-density srcset remain unchanged.
- Returned services to three leading photo cards plus four compact supporting cards, preserving every service link and modal.
- Removed the duplicate process photo film. Moved the single retained project film into a keyboard-accessible native details disclosure after the project showcase, so the before/after comparison leads the work section. Verified closing the disclosure pauses playback.
- Simplified introduction columns and credentials spacing. If the optional certification strip is enabled, it is a single static, wrapping list instead of repeated scrolling content.
- Validation: 93 route/interaction checks, 210 responsive/logo checks across 15 widths and 14 routes, 15 steady-slider checks, and nine cleanup/disclosure checks passed. Zero JavaScript exceptions. All 38 PHP files parsed and diff whitespace checks passed. Screenshot refreshed.

## End-to-end bug audit

See `docs/QA-AUDIT.md` for reproduced bugs, fixes, exact test coverage, rerun commands and production gates. Fixed preference initialization, dynamic reduced motion, tab keyboard controls, duplicate form submission, project-button contrast, upload transaction cleanup and social-image metadata. Current executed suites total 525 browser assertions, plus eight isolated PHP regressions and the deliberately rejected multipart upload/storage check. No real email-delivery claim is made.

## Logo label cleanup

Removed the separate header brand-name/subtitle spans and the repeated company-name paragraph beneath the footer logo. Original image artwork, accessible home-link label, image alternative text and legal company/copyright details are unchanged. Revalidated 210 responsive/logo checks and 93 route/interaction assertions, with zero JavaScript exceptions; 39 PHP files parsed and whitespace checks passed. Theme screenshot refreshed.
