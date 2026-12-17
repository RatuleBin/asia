# LakeCare Forms

One plugin for all LakeCare website forms.

| Form | Shortcode | Submissions saved under |
|------|-----------|-------------------------|
| Contact form | `[care_contact_form]` | LakeCare Forms → Inquiries |
| Care Advocacy Intake | `[care_intake_form]` | LakeCare Forms → Intake Forms |

Admin menu: **LakeCare Forms** → Overview, Inquiries, Intake Forms, Contact Form Settings, Intake Form Settings. Inquiries can be searched by title, name, organization, email, phone, or topic; intake entries can be searched by contact, organization, or email. Open a record to review its saved details; WordPress bulk actions can move selected records to Trash. These private submission lists and records require administrator-level `manage_options` access.

The LakeCare theme uses `[care_contact_form]` on Contact Us and routes CARE Media inquiries to that form. Partnership and workshop links prefill inquiry details; the form can capture organization, program interest, workshop topic, estimated participants, timeline, and goals. `[care_intake_form]` remains available for approved intake workflows but is not currently advertised as a public service. Theme templates show a fallback if this plugin is not active.

Before accepting submissions, verify recipient addresses and whether database entry storage is enabled in both settings pages, and test WordPress email delivery. Contact entries may include names, email addresses, phone numbers, organizations and messages. Intake entries additionally include organizational program information and a signature upload, which is emailed as an attachment. When saved, signatures are not linked publicly and are served through an administrator-only download action. The plugin writes Apache and IIS access-deny files to the upload folder; confirm the host honors those rules. On Nginx, configure the server to deny direct web requests to `lakecare-intake` under the site's configured uploads directory. Review access and retention practices and the site's Privacy Policy before going live.

## Upgrading from the two separate plugins
1. Upload and activate **LakeCare Forms**. (If the old plugins are still active it will ask you to deactivate them first.)
2. Deactivate and delete **LakeCare Contact Form** and **LakeCare Care Advocacy Intake Form**.

Shortcodes, settings, saved submissions and rate-limit counters all carry over because the option names and post types are unchanged. Nothing on your pages needs editing.

## Adding a new form later
1. Create a folder `forms/<name>/` with the same layout as the existing ones:
   ```
   forms/<name>/form.php
   forms/<name>/templates/form.php
   forms/<name>/assets/css/form.css
   forms/<name>/assets/js/form.js
   ```
2. In `form.php`, define a class that `extends LCF_Form` and end the file with `return 'Your_Class_Name';`.
   Copy `forms/contact/form.php` as a starting point. You must supply:
   - `config()` – id, label, shortcode, AJAX action, post type, option name, settings slug/group, rate-limit prefix, JS object name, asset handle, post-type labels
   - `default_settings()`, `sanitize_settings()`, `render_settings_page()`
   - `handle_submission()` – validate, save, email
   - `localize_data()`, `render_template()`
   - `admin_columns()`, `admin_column_content()`, `render_meta_box()`
3. Upload. The form is discovered automatically. It gets its shortcode, AJAX hooks, submissions list, settings page and overview entry with no other file edits.

Use a **unique** shortcode, AJAX action, post type slug and option name for each form.

## Structure
```
lakecare-forms.php          bootstrap
includes/class-lcf-form.php      shared base class (shortcode, assets, AJAX, rate limit, post type, settings)
includes/class-lcf-registry.php  auto-discovers /forms/*/form.php, builds the admin menu + overview
forms/contact/                   contact form
forms/intake/                    intake form
```
