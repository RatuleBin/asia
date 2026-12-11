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
  - Sustainability in Life — `/care-next/sustainability-in-life/`
  - The CARE Project — `/care-next/the-care-project/`
- **CARE Media** — `/care-media/`
- **Booking Now** — `/booking-now/`
- **Partnerships** — `/partnership/`
- **Contact Us** — `/contact-us/`
- **Privacy Policy** — `/privacy-policy/`

The supplied designs are implemented as scoped page styles with Inter and Judson typography, responsive layouts, and the CARE Media email-inquiry drawer. CARE Faith, CARE Community, The CARE Project, and Matters of the Heart use dedicated, responsive page templates. The icon logo is used in the masthead; the supplied full CARE wordmark and “Rooted in healing, built for growth.” tagline appear in the footer. The Privacy Policy uses its dedicated responsive document template and table of contents. The theme provisions the requested main navigation and footer links, creates the named pages when missing, and sets Home as the front page only when no front page is already configured. Existing pages with these slugs are left intact; a template is assigned only if the page does not already have one.

## Install

1. Upload this folder as a theme under `wp-content/themes/lakecare` (or zip the theme directory and upload it in **Appearance → Themes → Add New → Upload Theme**).
2. Activate **LakeCare**.
3. Visit **Pages** to edit the created page titles or publish state. Use the provided template files for page layout.

The Contact Us and CARE Media forms, plus the Matters of the Heart course-access request, prepare an email draft addressed to `info@lakecare.com`; visitors must review and send it themselves. The theme does not transmit or store these form details, send messages, enroll participants, or grant course access. The forms have a mail-client fallback and never put names or email addresses in HTTP query strings. Partnership calls to action use the local `/contact-us/` route with a non-sensitive inquiry-type value to preselect the form.
