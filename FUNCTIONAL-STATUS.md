# LakeCare functionality status

This inventory distinguishes features present in the repository from features that require a live WordPress environment, client data, or additional development. A feature listed as implemented has not thereby been approved or verified on the live site.

## Implemented in the repository

| Area | Current implementation |
| --- | --- |
| Organization and navigation | LakeCare is presented as the parent organization with four divisions. About Us is the central About page. CARE Next links to CARE Faith Youth and CARE Community Youth only. Legacy About LakeCare URLs redirect to About Us. |
| CARE Next | Faith and community pathways have separate audiences and inquiry links. Workshop links can prefill the requested workshop topic. Existing CARE Project and Sustainability in Life pages and their content are preserved; the theme does not automatically draft them. |
| CARE Advocacy and Matters of the Heart | CARE Advocacy lists the client-approved offerings and distinguishes individual service inquiries from organizational partnership inquiries. The supplied Matters of the Heart opening description and Romans 8:29 foundation are present. |
| CareFirst Academy | The public Academy information page remains available. The embedded Academy course platform is disabled by default; the Academy Courses page shows an unavailable notice and contact route. The embedded platform can be explicitly enabled through `LAKECARE_ENABLE_EMBEDDED_CAREFIRST_COURSES` in `wp-config.php`. |
| Complimentary course support | The LMS implementation remains in the repository but is not loaded by the theme by default. If explicitly enabled, it supports direct account creation, enrollment, and dashboard access for a published zero-price course marked complimentary. |
| Course platform | Student accounts, lessons, progress, Stripe Checkout, and enrollment features remain in the bundled source, but are inactive by default in the theme. A separately installed plugin must be deactivated separately if the platform is to remain disabled. |
| Partnerships and forms | The form templates and implementation remain in the repository, but the embedded contact/intake module is disabled by default. The Contact page shows an unavailable notice. It can be explicitly enabled with `LAKECARE_ENABLE_EMBEDDED_FORMS`; a separately installed plugin must be deactivated separately if forms must stay unavailable. Existing submissions are retained. |
| Session Booking | The embedded booking module is disabled by default and the Booking page shows an unavailable notice. It can be explicitly enabled with `LAKECARE_ENABLE_EMBEDDED_SESSION_BOOKING`; a separately installed plugin must be deactivated separately if booking must stay unavailable. Existing booking records are retained. |
| Theme integration | Contact/intake forms, Session Booking, and CareFirst Courses remain bundled as source but do not boot from the theme unless explicitly enabled with their `LAKECARE_ENABLE_EMBEDDED_*` constants. Standalone plugin archives and existing database data remain for compatibility; active standalone plugins must be deactivated separately. |

## Requires live WordPress or external service testing

- Test the full menu, submenu keyboard/touch behavior, navigation, every internal link, and all breakpoints on desktop, tablet, and mobile.
- Complete complimentary course registration against a real published course, verify account creation and automatic enrollment, and confirm student access.
- Configure Stripe credentials and webhook signing, then test paid checkout, cancellation, webhook fulfillment, account creation, and confirmation emails in Stripe test mode before any live payment.
- Configure WordPress outbound email and verify form submissions, booking notices, status emails, password reset, and new student account emails arrive at the intended recipients.
- Verify database permissions, dashboard access restrictions, course material protection, and administrator management using separate student, partner, and administrator accounts.
- Confirm the booking plugin install/activation and database initialization on the production WordPress/PHP/database versions.
- Validate the actual installed theme, page assignments, image loading, typography, colors, and responsive rendering in the target browser/device environment.

## Not available or blocked pending client/platform input

- The organizational partner login and licensed-resource portal are not implemented. The Partnerships page explicitly says access is not currently available; no curriculum download or partner login is advertised.
- The actual complimentary course record, final course copy, and approved learning materials must be loaded and published in the Academy platform. The zero-price enrollment feature alone does not create or supply the course curriculum.
- Booking services remain unpublished until LakeCare approves exact session titles, descriptions, durations, availability, and prerequisites. The repository does not contain a client-approved final service list.
- The website has a Privacy Policy page but no approved Terms of Use or separate confidentiality agreement acceptance workflow. Client-approved policy text and legal review are required before implementing consent capture; the current enrollment form must not be represented as recording those agreements.
- The contact details supplied in prior theme content were not confirmed as current. Direct phone and email references were removed from the public contact and footer areas; LakeCare should provide verified contact information if it should be displayed.
- Production imagery, trailers, and finalized promotional copy for How I Got Here and Hear Us Out have not been supplied; these productions remain identified as in development without placeholder artwork.
- Team photographs, biographies, affiliate marks, and any claims about their accuracy require client verification; this repository cannot establish their current factual accuracy.
- The current Stripe account, email provider, user-registration configuration, hosting cache rules, and authorized organization roster are environment-specific and cannot be confirmed from source code.
