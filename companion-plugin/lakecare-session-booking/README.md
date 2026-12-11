# Session Booking (LakeCare companion plugin)

This is a standalone WordPress plugin bundled alongside the LakeCare theme source. It powers the `[session_booking]` shortcode used by the theme's Booking Now page.

## Install

Upload `lakecare-session-booking.zip` from the parent `companion-plugin` directory in **Plugins → Add New Plugin → Upload Plugin**, then activate **Session Booking**. Theme activation alone does not activate this plugin.

After activation, open **Bookings → Settings** to set working days/hours, the WordPress site timezone, admin notification email, and meeting details. The seeded schedule is weekdays, 9:00–17:00, with 24 hours' minimum notice; bookings are pending approval unless auto-confirm is enabled. Configure and test outgoing WordPress email before accepting live bookings.

The plugin stores booking personal information in the site's WordPress database and sends booking details through the configured email provider. Do not request sensitive medical, crisis, or payment details in booking notes. Deleting the plugin permanently removes its booking table, saved settings, and seeded session entries.

## Source

Based on the Session Booking 1.5.0 package supplied for LakeCare; updated to 1.5.4 for LakeCare styling, stricter field validation, availability locking against simultaneous duplicate bookings, accurate email-delivery feedback, the LakeCare primary #2A8E9C and secondary #646464 palette, and early asset loading on booking pages. Licensed GPL-2.0-or-later.
