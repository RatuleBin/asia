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
