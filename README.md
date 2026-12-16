# LakeCare WordPress Theme

LakeCare is the parent organization for four divisions: CareFirst Academy, CARE Advocacy, CARE Next, and CARE Media. The theme provides responsive templates, shared LakeCare styling, and navigation. Contact/intake forms and session booking are disabled by default; the bundled CareFirst Academy course platform is enabled by default unless explicitly disabled.

## Public pages

- Home — `/`
- About Us — `/about-us/` (the single central About page)
- Our Team — `/our-team/`
- CareFirst Academy — `/carefirst-academy/` (informational landing page)
- Academy Courses — `/academy-courses/` (course catalog appears when approved courses and the platform are available; no placeholder courses are displayed)
- CARE Advocacy — `/care-advocacy/`
  - Matters of the Heart — `/matters-of-the-heart/`
- CARE Next — `/care-next/`
  - CARE Faith Youth — `/care-next/care-faith/`
  - CARE Community Youth — `/care-next/care-community/`
- CARE Media — `/care-media/`
- Partnerships — `/partnership/`
- Contact — `/contact-us/`
- Privacy Policy — `/privacy-policy/`

Legacy About LakeCare URLs redirect to About Us. Existing pages and their content, templates, and hierarchy are preserved during theme setup; the theme does not automatically draft legacy pages.

## Setup

1. Upload this theme to the fixed folder `wp-content/themes/kewa-main` and activate **LakeCare**.
2. Contact/intake forms and Session Booking are disabled by default. To enable either bundled module, define its boolean opt-in constant as `true` in `wp-config.php`: `LAKECARE_ENABLE_EMBEDDED_FORMS` or `LAKECARE_ENABLE_EMBEDDED_SESSION_BOOKING`. The bundled CareFirst Academy course platform loads by default unless `LAKECARE_DISABLE_EMBEDDED_CAREFIRST_COURSES` is set to `true`; an active standalone course plugin is detected to avoid duplicate loading. Live availability still depends on published, approved course records and site configuration.
3. If a standalone LakeCare Forms, Session Booking, or CareFirst Courses plugin is separately installed and active, deactivate it separately; theme-level switches do not deactivate standalone plugins. Existing submissions, bookings, and course data are retained.
4. If you enable a form module, review its recipient and retention settings before accepting submissions. The Contact form supports individual, partnership, workshop, media, production, and story inquiries.
5. Before promoting Academy registration, review course titles, descriptions, curriculum, enrollment, and prices on the platform. A published zero-price course can enroll students only after an administrator explicitly marks it complimentary. Add and approve complimentary course content before offering registration. Configure and test Stripe before accepting paid enrollments.
6. Legacy Session Booking offerings are retained as drafts pending service approval. Add or update approved session names, descriptions, durations, and prerequisites before publishing them. Availability is restricted to Monday through Friday. Configure the site timezone, notification recipients, meeting details, and email delivery before accepting bookings.
7. The organizational resource portal is not implemented or advertised as available. Do not publish or share licensed curriculum until an authorized access workflow and agreements are in place.

## Cache refresh

The theme requests cache purges from supported WordPress cache integrations when public content is saved, the theme is switched or upgraded, and from the administrator-only **Tools → LakeCare Cache** screen. Integrations currently supported are LiteSpeed Cache, WP Rocket, W3 Total Cache, WP Super Cache, SiteGround Optimizer, and Autoptimize. Theme stylesheet and script URLs also use file-modified versions for browser cache busting. The theme does not delete transients or flush shared object-cache data. Host-level, CDN, and browser caches can only be cleared when their provider exposes an integration or through that provider’s controls.

## Verification limits

Static checks can verify source syntax, bundled archive integrity, and source/archive synchronization. Live account creation, password recovery email, Stripe transactions, form delivery, appointment notifications, role permissions, and responsive rendering require a configured WordPress environment and must be tested there. See [FUNCTIONAL-STATUS.md](FUNCTIONAL-STATUS.md) for implementation state and client inputs still needed.

If explicitly enabled, the theme-integrated form module stores submissions in WordPress when saving is enabled and emails configured recipients. The CARE Advocacy intake form also accepts a signature file; manage it as sensitive information. Existing submissions and session bookings remain stored and are not deleted when these modules are disabled. Existing course data is retained if the Academy platform is disabled. The Privacy Policy and any legal, confidentiality, or retention language require client and legal review before final approval.
