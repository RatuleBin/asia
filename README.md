# LakeCare WordPress Theme

A lightweight, full-bleed WordPress theme for the supplied LakeCare pages. The theme provides dedicated page templates and creates or reconciles the corresponding published pages on activation and during versioned structure updates:

- **Home** — `/`
- **About Us** — `/about-us/`
- **Our Team** — `/our-team/`
  - Kewa Lake — `/our-team/kewa-lake/`
  - Keziah Kazi — `/our-team/keziah-kazi/`
  - Nason Buchanan — `/our-team/nason-buchanan/`
- **About LakeCare** — `/about-lakecare/`
- **CareFirst Academy** — `/carefirst-academy/` (responsive Academy page with a CareFirst Courses catalogue and student login)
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

The supplied designs are implemented as scoped page styles with a shared LakeCare palette (primary `#2A8E9C`, secondary `#646464`), Inter and Judson typography, and responsive layouts. About Us, Our Team, the three team member profiles, About LakeCare, CareFirst Academy, CARE Faith, CARE Community, The CARE Project, and Matters of the Heart use dedicated page templates. The Academy template reproduces the provided learning page content and connects to the bundled CareFirst Courses catalogue, enrollment flow, student dashboard, and login. The Contact Us page and CARE Media inquiry links use the LakeCare Forms contact form; CARE Advocacy includes the organizational intake form. The icon logo is used in the masthead; the supplied full CARE wordmark and “Rooted in healing, built for growth.” tagline appear in the footer. The Privacy Policy uses its dedicated responsive document template and table of contents. The theme provisions the requested navigation and footer links, creates named pages when missing, and sets Home as the front page during the next versioned structure update. Existing page content is preserved. During structure migrations, theme managed pages are reconciled to their dedicated templates even if a page builder or stale template had previously been selected.

## Install

1. Upload this folder as a theme under `wp-content/themes/lakecare` (or zip the theme directory and upload it in **Appearance → Themes → Add New → Upload Theme**).
2. Activate **LakeCare**.
3. The theme displays a one click setup notice in WordPress Admin when a bundled feature plugin is missing or inactive. Click **Install and activate required plugins** to set up **Session Booking**, **LakeCare Forms**, and **CareFirst Courses** from the included packages. If the old standalone LakeCare contact or intake plugins are active, deactivate those first to avoid duplicate form handlers. The setup action requires plugin install and activation permissions plus writable WordPress plugin files.
4. In **Bookings → Settings**, set LakeCare's schedule, timezone, meeting details, and recipient address. In **LakeCare Forms → Contact Form Settings** and **Intake Form Settings**, confirm recipient addresses and submission storage settings. Booking requests require manual approval by default. Configure and test WordPress email delivery before accepting live forms or bookings.
5. In **CareFirst Academy → Settings**, import the optional starter courses or create and publish your own courses. Review all titles, descriptions, images, and prices before publishing. Stripe payments are not ready until you connect and test your own Stripe account; use the plugin's documented demo mode only for testing.
6. Visit **Pages** to edit created page titles or publish state. The Academy course list updates from published CareFirst Courses content. The Booking Now page uses the booking shortcode and displays a contact fallback until Session Booking is active; Contact Us and CARE Advocacy display a fallback if LakeCare Forms is inactive.

The booking plugin stores booking details (including name, email, optional phone/notes, selected service, date/time, and status) in the site's WordPress database and can send those details through the configured email provider. Do not collect sensitive medical, crisis, or payment information in booking notes. **Uninstalling the booking plugin deletes its booking records and session entries.** Review and adapt the Privacy Policy to LakeCare's actual retention and operational practices.

The LakeCare Forms plugin handles Contact Us, CARE Media, and CARE Advocacy organizational intake submissions. Contact and intake records are stored in WordPress when their respective **Save entries** settings are enabled, and are also emailed to the configured recipients. The intake form accepts a signature file; configure recipients and retention carefully and review uploaded files as sensitive information. The Matters of the Heart course-access request also routes through the shared contact form with a preselected topic; submitting an inquiry does not enroll participants or grant course access. Partnership and CARE Media links use local `/contact-us/` routes with non-sensitive inquiry types.
