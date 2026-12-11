# LakeCare WordPress Theme

A lightweight, full-bleed WordPress theme for the supplied LakeCare pages. The theme provides dedicated page templates and creates the corresponding published pages the first time the theme is activated:

- **Home** — `/`
- **About LakeCare** — `/about-lakecare/`
- **CAREFirst Academy** — `/carefirst-academy/`
- **CARE Advocacy** — `/care-advocacy/`
  - Matters of the Heart — `/matters-of-the-heart/`
- **CARE Next** — `/care-next/`
  - **CARE Faith** — `/care-next/care-faith/`
  - **CARE Community** — `/care-next/care-community/`
  - **Sustainability in Life** — `/care-next/sustainability-in-life/` (dedicated responsive page with personal and professional development pathways)
  - The CARE Project — `/care-next/the-care-project/`
- **CARE Media** — `/care-media/`
- **Booking Now** — `/booking-now/`
- **Partnerships** — `/partnership/`
- **Contact Us** — `/contact-us/`
- **Privacy Policy** — `/privacy-policy/`

The supplied designs are implemented as scoped page styles with a shared LakeCare palette (primary `#2A8E9C`, secondary `#646464`), Inter and Judson typography, responsive layouts, and the CARE Media email-inquiry drawer. CARE Faith, CARE Community, The CARE Project, and Matters of the Heart use dedicated, responsive page templates. The icon logo is used in the masthead; the supplied full CARE wordmark and “Rooted in healing, built for growth.” tagline appear in the footer. The Privacy Policy uses its dedicated responsive document template and table of contents. The theme provisions the requested main navigation and footer links, creates the named pages when missing, and sets Home as the front page only when no front page is already configured. Existing page content is preserved. Templates are assigned when a page has no template, while Booking Now is set to its dedicated template to ensure the booking widget renders; the Session Booking companion plugin must also be installed and active.

## Install

1. Upload this folder as a theme under `wp-content/themes/lakecare` (or zip the theme directory and upload it in **Appearance → Themes → Add New → Upload Theme**).
2. Activate **LakeCare**.
3. Install the companion booking plugin by uploading `companion-plugin/lakecare-session-booking.zip` in **Plugins → Add New Plugin → Upload Plugin**, then activate **Session Booking**. The theme and plugin are separate WordPress components; activating the theme does not activate the booking plugin.
4. In **Bookings → Settings**, set LakeCare's schedule, timezone, meeting details, and recipient address. Booking requests require manual approval by default. Configure and test WordPress email delivery before accepting live bookings.
5. Visit **Pages** to edit the created page titles or publish state. The Booking Now page uses the plugin shortcode and displays a contact fallback until the plugin is active.

The booking plugin stores booking details (including name, email, optional phone/notes, selected service, date/time, and status) in the site's WordPress database and can send those details through the configured email provider. Do not collect sensitive medical, crisis, or payment information in booking notes. **Uninstalling the booking plugin deletes its booking records and session entries.** Review and adapt the Privacy Policy to LakeCare's actual retention and operational practices.

The Contact Us and CARE Media forms, plus the Matters of the Heart course-access request, only prepare email drafts addressed to `info@lakecare.com`; visitors must review and send them. Those email-draft forms do not store or submit entries to WordPress, enroll participants, or grant course access. Their mailto fallbacks keep names and email addresses out of HTTP query strings. Partnership calls to action use a local `/contact-us/` route with a non-sensitive inquiry type to preselect the form.
