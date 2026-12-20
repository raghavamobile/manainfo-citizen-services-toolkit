# Changelog

All notable project changes are documented here.

## 0.5.0 - 2026-12-20

- Add a hierarchical `mana_service_category` taxonomy for Citizen Services.
- Add a public category dropdown and category labels on service cards.
- Apply category filters through the WordPress taxonomy query and retain selected filters across pagination.
- Add a real WordPress/MySQL integration test suite for taxonomy registration, language output, legacy fallback, multilingual search and category filtering.
- Add Composer PHPUnit dependencies and a GitHub Actions WordPress integration job.



## 0.4.0 - 2026-12-20

- Add separate Telugu and English service title fields.
- Add separate Telugu and English plain-text description fields.
- Render Telugu, English or bilingual titles and descriptions according to the shortcode language attribute.
- Fall back to the legacy WordPress title and content when translated fields are empty, so existing records need no migration.
- Extend keyword search to legacy post content and both languages' title and description metadata.
- Add automated contract coverage for registered language fields, language-tagged output and multilingual search.
- Preserve the existing service metadata, pagination, security and shortcode behavior.
- Merge PR #4 after PHP 7.4 and PHP 8.3 checks passed.
- Install and activate version 0.4.0 on the live MANAINFO site.
- Add Telugu and English titles to the eight published service entries.
- Verify Telugu, English and bilingual directory modes and search using Telugu and English title terms.



## 0.3.0 - 2026-12-20

- Add accessible previous/next pagination to the service directory shortcode.
- Preserve keyword search while navigating between result pages.
- Use a unique search field ID for every shortcode instance and limit search input to 100 characters.
- Normalize the show_search attribute so 0, false, no and off all disable the search form.
- Validate review dates strictly as real YYYY-MM-DD calendar dates.
- Restrict official source URLs to HTTP and HTTPS schemes.
- Require permission to edit the specific service record when writing registered REST metadata.
- Enable WordPress custom-fields support so registered service metadata is available through the REST API.
- Add automated contract tests and PHP compatibility checks for PHP 7.4 and 8.3.
- Merge PR #1 after both PHP CI jobs passed.
- Install and activate version 0.3.0 on the live MANAINFO site; verify pagination, preserved search, no-results behavior and HTTP 200 responses.



## 0.2.0 - 2026-12-20

- Exposed the Citizen Services content type to authenticated WordPress REST tooling.
- Registered service metadata fields with REST schemas, sanitizers, and editor capability checks.
- Installed and activated plugin version 0.2.0 on the live MANAINFO website.
- Published the Citizen Services Directory page and eight initial service listings with Telugu and English descriptions.
- Tested live shortcode rendering, MeeSeva keyword filtering, and no-results behavior; the directory page returned HTTP 200.
- Added a link to the directory from the existing Services & Information page and the site's Important Links navigation submenu.
- Expanded Registration & Stamps, eMunicipal and ePASS entries using current official portal information.



## 0.1.0 - 2026-12-20

- Created the initial public repository.
- Added project README, contribution guidance, and documentation.
- Added the first WordPress plugin source file.
- Added a dashboard-managed Citizen Services content type.
- Added service metadata fields and the `[manainfo_services]` shortcode.
- Added bilingual Telugu/English interface labels, keyword search, and responsive card styles.
- Version 0.1.0 was the initial Alpha deployment and was subsequently updated to 0.2.0.

The project remains an early alpha, not a stable production release. Additional browser/device, accessibility, security and service-content reviews remain necessary.
