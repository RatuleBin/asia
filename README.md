# LakeCare WordPress Theme

A lightweight, full-bleed WordPress theme for the supplied LakeCare pages. The theme provides three dedicated page templates and creates the corresponding published pages the first time the theme is activated:

- **CARE Media** — `/care-media/`
- **Partnerships & Organizational Licensing** — `/partnership/`
- **CARE Advocacy** — `/care-advocacy/`

The supplied designs are implemented as scoped page styles with Inter and Judson typography, responsive layouts, and the CARE Media email-inquiry drawer. On activation, existing pages with these slugs are left intact; a template is assigned only if the page does not already have one.

## Install

1. Upload this folder as a theme under `wp-content/themes/lakecare` (or zip the theme directory and upload it in **Appearance → Themes → Add New → Upload Theme**).
2. Activate **LakeCare**.
3. Visit **Pages** to edit the created page titles or publish state. Use the provided template files for page layout.

The CARE Media inquiry form opens the visitor's configured email application addressed to `info@lakecare.com`. Partnership calls to action use the site's `/contact-us/` URL and expected inquiry query parameters.
