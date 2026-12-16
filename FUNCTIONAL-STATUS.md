# LakeCare website functionality review

**Review date:** 2026-12-12

**Scope:** Repository-level review of theme templates, navigation, bundled plugins, booking and inquiry code, and documented setup. This is not a live-site or production configuration test. Code being present does not mean a service is enabled, approved, or operational on the hosted site.

## Current review findings

| Area | Repository finding | Status |
| --- | --- | --- |
| LakeCare identity and divisions | Header/footer and About Us present CareFirst Academy, CARE Advocacy, CARE Next, and CARE Media. Search of tracked source found no “Lake Career Consulting” / “LakeCare Consulting” legacy brand wording. Contact page has separate individual-service and organization-partnership routes. | Implemented in theme; browser verification pending |
| Public navigation | Header has the main division links and a CARE Next submenu with CARE Faith Youth and CARE Community Youth. Footer links to the four divisions, About, Partnerships, Contact, and Privacy Policy. The CARE Project is not linked from navigation. | Static source reviewed; destinations and touch/keyboard behavior not browser-tested |
| Retired/pending initiatives | The CARE Project URLs redirect to CARE Next; Sustainability in Life URLs redirect to About Us pending placement review. Both former page copies are preserved in private archive PHP files, not page templates. Beyond the Bars remains only in the private CARE Project archive. None are in public navigation or CARE Next pathways. | Implemented in theme; verify redirects on WordPress |
| Booking page and calls to action | `/booking-now/` has a booking template and displays a clear unavailable state if the shortcode is absent. No general booking CTA was found in the main header/footer or reviewed program templates. Individual-care inquiries use Contact; organizational inquiries use Partnerships. | Booking page exists; scheduler disabled by default in theme unless the standalone plugin is active or the explicit embedded-module constant is enabled |
| Appointment availability | Booking code rejects Saturday/Sunday both when listing times and when validating a submitted booking. Default hours are Monday–Friday, 09:00–17:00 in the WordPress timezone; administrators can configure hours, interval, buffers, notice, and blocked dates. | Rule present in source; production timezone/settings not verified |
| Session catalog | The bundled legacy catalog contains 30-Minute Discovery Call (30 min), Guidance Session (90 min), Sozo Inner Healing Session (150 min), Forgiveness Session (90 min), and Next Step Session (90 min). Migration code takes those legacy services out of Published status and seeds new ones as drafts. No client-approved final service names, copy, durations, or prerequisites were supplied in this repository review. | Kept unavailable pending LakeCare approval; do not publish based on legacy metadata |
| Booking intake and safeguards | Scheduler requests name/email, optional phone/notes, and requires acknowledgement of configured prerequisites. Server-side checks validate prerequisites, weekday, availability, and inputs, and recheck the selected slot before saving. The booking plugin has notifications and confirmation/status email templates. It does not process booking payments. | Implemented in source; live submissions, email delivery, and administrator workflow not tested |
| Contact, partnership, workshop, and media forms | LakeCare Forms supports categorized inquiries, program/workshop fields, organization, estimated participants, timeline, and partnership goals. Source supports saving entries and sending an automatic visitor confirmation; recipient defaults to WordPress `admin_email`, with settings for recipients and confirmation. Media CTAs use website inquiry categories. | Implemented in source; form module is disabled by default in theme unless a standalone plugin is active or explicitly enabled. Submission delivery/configuration not tested |
| CareFirst Academy public pages | Academy landing page is informational, omits pricing/reviews/course-specific details, and has Explore Courses, Student Login, and organizational-access links. The Courses page renders the Academy catalog shortcode when available, keeping course pricing and enrollment inside the platform. | Implemented in source; routes and rendering need live verification |
| CareFirst Academy login and courses | Bundled course plugin contains student accounts, complimentary enrollment, Stripe Checkout, account access, progress storage, course dashboard, and WordPress password recovery. Lesson UI supports completion progress and gates the final exam until other lessons are complete. Theme-embedded platform now loads by default unless `LAKECARE_DISABLE_EMBEDDED_CAREFIRST_COURSES` is set; an active standalone plugin is detected to avoid duplicate loading. | Code enabled by default; installed course records, account email, protected access, and student flows require live verification |
| Complimentary course | Free enrollment code can create/sign in an account, record active enrollment for a published zero-price course marked complimentary, and redirect to the course dashboard. A clearly labeled temporary demo course is added only by an explicit administrator action; it is not approved production curriculum. | Code path present; actual approved course, automatic access, and continuation behavior unverified on site |
| Paid course payments | Paid enrollment requires a valid Stripe secret unless explicit demo mode is selected. Stripe webhook code handles fulfillment. Demo mode must not be used for live sales. | Requires site/plugin activation, Stripe account keys and webhook setup, followed by test-mode transactions; none verified here |
| Organizational portal and licensed materials | No functioning organizational login/resource portal was found. Partnerships page explicitly says the secure portal is not currently available and does not provide public curriculum downloads. | Not implemented; requires a separately designed/authorized partner-access system and resource permissions |
| Terms and confidentiality acceptance | Privacy Policy exists. No approved Terms of Use or standalone confidentiality agreement acceptance workflow was found in the reviewed enrollment/booking flow. | Not implemented; needs client-approved text and legal review before capturing consent |
| Contact information | Contact and footer use LakeCare page links rather than an unverified direct phone/email. Contact form recipients depend on live WordPress settings. The current recipient address and public contact details cannot be confirmed from source. | Requires site-owner confirmation of desired public contact details and verification of mail settings |
| Responsive behavior and links | Responsive CSS and internal destinations are present in source, but not exercised in a browser at desktop/tablet/mobile sizes. A complete automated route crawl is not available from this source-only environment. | Static review only; browser/device verification pending |

## Validation performed for this review

- Searched repository PHP/theme source for legacy “Lake Career Consulting” / “LakeCare Consulting” language; no matches found.
- Checked booking CTA references and main navigation/footer source; no generic booking button was found there.
- Ran `node --check` for JavaScript files under `assets/` and `companion-plugin/`; passed.
- Ran `git diff --check`; passed (worktree was clean during review).
- PHP lint and live WordPress tests could not be run because PHP/WordPress runtime, database, and site configuration are not available in this environment.

## Items requiring owner input or live access

1. Approve the final individual session catalog: exact names, descriptions, durations, eligibility/prerequisite wording, and whether any services should be bookable. Until then, keep legacy sessions unpublished.
2. Confirm whether scheduling should remain unavailable or be activated after approval; confirm the live WordPress timezone, hours, notification recipients, and booking plugin activation.
3. Provide access to a staging WordPress environment and test accounts for participant, administrator, and (when built) organizational-partner testing. Do not provide secrets in chat; configure them in the hosting/plugin settings.
4. Configure and test the site email provider and recipient addresses; test form acknowledgements, admin notifications, booking confirmation/status messages, password recovery, and Academy welcome emails.
5. Connect Stripe test credentials/webhook on staging before testing paid enrollment; only enable production credentials after explicit approval.
6. Decide on the authorized organizational portal approach and which curriculum/materials partners may access.
7. Approve Terms/confidentiality language and any intake consent/prerequisite requirements before implementation.
8. Supply any public phone/email details desired on the Contact page.
9. Review unapproved CARE Next pages before any final content approval; keep Sustainability in Life and Beyond the Bars placement pending internal review.

**Approval boundary:** The repository review does not grant approval to CARE Next, CARE Faith Youth, or CARE Community Youth and does not constitute final functional approval of any page or workflow.
