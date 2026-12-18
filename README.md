# LakeCare Fresh WordPress Theme

This standalone theme was assembled from the latest rendered page files tracked on the repository's `main` branch. It preserves the captured page markup and copy. CSS contained in each page's snapshot `<style>` blocks is extracted into a page-specific stylesheet under `assets/css/snapshots/` and enqueued only for that page. The Home stylesheet also keeps Elementor entrance-animation elements visible if frontend JavaScript does not initialize. External stylesheet links remain as captured.

## Brand consistency
All pages share the LakeCare design tokens from the captured Elementor site kit: Judson headings, Inter body text, slate primary/text colors, teal actions, pale blue/surface colors, and a consistent form/button treatment. The shared stylesheet is loaded after captured page and plugin CSS, while preserving intentional contrast such as white text over dark hero imagery. Smooth anchor scrolling respects reduced-motion preferences.

## Install
1. Use the provided `lakecare-theme.zip` package, or package the repository-root theme files into a theme ZIP.
2. In WordPress, go to **Appearance → Themes → Add New → Upload Theme** and upload the ZIP.
3. Activate **LakeCare Fresh**. The theme creates only missing page records using the captured page titles; it does not overwrite existing pages. It assigns the captured Home page only when WordPress has no static front page selected.
4. Keep the companion plugins used by the captured pages active: CareFirst Courses, LakeCare Forms, and Session Booking. Their shortcodes are used to render live course, contact, booking, and student dashboard features with current nonces.

## Important portability note
Captured page images and the Elementskit icon font are bundled in the theme under `assets/images/uploads/` and `assets/css/vendor/elementskit/`; image `srcset` attributes are removed where only the captured primary image is bundled, so those images load from the theme rather than the source site. The repository still references external Elementor/Elementskit/plugin styles and generated Elementor page CSS at `olive-koala-859332.hostingersite.com` by default, because those framework and per-page CSS files are not bundled. This fixes image portability when the target site's `home_url()` differs from the source host, but exact styling still requires the companion plugins and generated page CSS. If those files have been copied to the target WordPress site, set `LAKECARE_SNAPSHOT_ASSET_ORIGIN` in `wp-config.php` to the target site's origin (for example, `https://example.com`). Keep the required Elementor/Elementskit plugin versions available. Those external plugin CSS/media files are not present in the repository, so exact visual parity on a clean unrelated WordPress install cannot be verified from these files alone.

Captured inline JavaScript is intentionally not replayed because it contains request-specific plugin configuration and expired security nonces. The theme reuses registered Elementor/Elementskit scripts where present and enqueues missing non-companion frontend scripts from the snapshot manifest. Interactive forms, booking, courses, and student dashboards are rendered through the active companion plugins so they receive fresh scripts and nonces.
