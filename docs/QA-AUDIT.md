# End-to-end QA audit — 2026-12-07

## Bugs fixed

1. **Accessibility preferences could crash page initialization.** A valid JSON `null` in saved settings caused a property-access exception. Null, arrays, strings and malformed JSON now fall back safely to an empty preference object.
2. **OS reduced-motion changes were ignored until reload.** The initial preference had been captured as a constant. Live changes now update behavior, stop the hero and comparison sweep, and expose reveal content. Turning the preference off does not silently override a visitor's pause.
3. **Secondary project-page button lacked contrast.** Homepage dark-hero button colors leaked through the shared `.hero__actions` class. Scoped those colors to `.hero`, restoring the readable default on project and other pages.
4. **Repeated submission events could send duplicate requests.** Disabling the button alone did not protect either form handler. Quote and waitlist now have in-flight guards, released after failed requests.
5. **Mixed valid/invalid attachments could leave orphan files.** Upload validation now completes for every file before moving any. Files already moved are removed if a subsequent move or quote-record creation fails. Upload normalization also tolerates missing and nested malformed names without warnings.
6. **Tab-role controls lacked standard keyboard behavior.** Hero/comparison tab lists now support Left/Right/Home/End navigation and roving tabindex synchronized with selection.
7. **Custom social image could retain wrong dimensions/alt.** Open Graph overrides now use the selected attachment's metadata instead of the fallback hero's dimensions and Harrison description.
8. **Developer tests must not ship in the theme ZIP.** Added `tests` to package exclusions.

## Executed validation

- **198 audit assertions**: 14 routes (homepage, archives, four projects and seven services), HTTP status, one H1, unique IDs, image alt attributes, local fragments, referenced local asset responses, 404 status, saved-preference corruption, live reduced-motion, keyboard tabs, duplicate quote/waitlist suppression and error recovery, nonce/no-cache and invalid REST payloads.
- The same audit runs **axe-core WCAG 2 A/AA and 2.1 AA rules** on all 14 routes; no violations reported in these rendered states after the contrast fix. Automated results do not certify full accessibility compliance.
- **93 existing route/interaction assertions** passed.
- **210 responsive/logo checks** passed: 14 routes × 15 widths from 320–1920px, plus portrait/landscape drawer checks.
- **15 steady-slider / high-density source assertions** and **nine homepage cleanup/disclosure assertions** passed.
- **Eight isolated PHP helper regressions** passed. An actual deliberately invalid multipart request containing a valid PDF followed by a disallowed extension returned 422 and left blueprint storage unchanged.
- All **39 PHP files** (38 theme files + isolated test) parsed; all three browser JavaScript files passed syntax checks; `git diff --check` passed.
- Installable theme ZIP generated and archive integrity checked. Developer tests, tooling, git and local artifacts excluded.

UI form submissions are intercepted with in-memory error responses; real endpoint calls use invalid payloads only. No valid customer inquiry, waitlist entry or notification was intentionally created by these tests.

## Repeatable regression sources

Install development dependencies outside the theme: `playwright-core`, `@sparticuz/chromium`, `axe-core`. Point `NODE_PATH` at that node_modules directory. With a LOCAL test WordPress instance running:

```sh
NODE_PATH=/path/to/node_modules node scripts/audit-site.cjs
php tests/php-regressions.php
DCS_TEST_BLUEPRINT_DIR=/path/to/test/wp-content/uploads/dcs-blueprints node tests/upload-rollback.mjs
```

`DCS_TEST_URL` overrides the local URL (default `http://127.0.0.1:8080`). `CHROMIUM_PATH` may override the browser binary; Linux runtimes may need browser shared libraries. Use a disposable test database; invalid endpoint tests still increment rate-limit counters. The browser audit fails fast on a regression. Do not run against the customer production database.

## Not verified / deployment gates

- Real inbox delivery, SMTP/DNS configuration, spam filtering and paid Square transactions.
- Production web-server rules, especially denial of direct access to `wp-content/uploads/dcs-blueprints/`. `.htaccess` is not honored by Nginx; configure an explicit deny rule and test unauthenticated access before accepting confidential plans.
- Plugin conflicts, every WordPress/PHP version, authenticated admin workflows and real hosting upload/body limits.
- Actual Safari/iOS and Firefox devices: executed browser automation uses Chromium. Review those browsers before launch.
- Full manual assistive-technology audit and every accessibility mode/contrast combination.
- Exhaustive external link/service uptime. Local route/media responses were checked; third-party destinations and media are outside this environment's network access.
- The high-density hero exports remain resampled, not native additional photographic detail.

Changes remain on the current working branch until explicitly pushed/reviewed. No claim of a bug-free production deployment is made.
