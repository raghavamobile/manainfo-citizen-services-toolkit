=== MANAINFO Citizen Services Toolkit ===
Contributors: raghavamobile
Tags: citizen-services, telangana, meeseva, bilingual
Requires at least: 6.4
Requires PHP: 7.4
Stable tag: 0.5.0
License: GPLv3 or later
License URI: https://www.gnu.org/licenses/gpl-3.0.html

Publish bilingual citizen-service information with an admin-managed service directory and the [manainfo_services] shortcode. Initially focused on Telangana, India.

== Description ==

MANAINFO Citizen Services Toolkit provides a WordPress content type for maintaining citizen-service descriptions, eligibility notes, document guidance, fee information, official URLs and review dates.

Features:
* Citizen Services content type in the WordPress dashboard.
* Separate Telugu and English service titles and descriptions entered by the editor.
* Hierarchical Service Categories with a public category filter.
* Category labels on service cards and category-aware pagination.
* WordPress integration tests for rendering, search, fallback and category filtering.
* Legacy title/content fallback keeps existing service entries compatible.
* Search matches legacy content and both language-specific title/description fields.
* Service metadata fields for eligibility, required documents, fees, official links and review dates.
* [manainfo_services] shortcode with keyword search.
* Responsive service cards and bilingual interface labels.
* Accessible previous/next pagination and bounded keyword search.
* Strict YYYY-MM-DD review-date validation and HTTP/HTTPS-only official URLs.
* Per-service edit permissions for registered REST metadata.
* Registered metadata fields for authenticated WordPress editor workflows.

The plugin does not automatically verify government rules, translate content, submit applications or collect citizen documents.

== Installation ==

1. Upload the plugin ZIP through WordPress Admin > Plugins > Add New > Upload Plugin, or copy the plugin directory into wp-content/plugins/.
2. Activate MANAINFO Citizen Services Toolkit.
3. Open Citizen Services > Add New and enter an item.
4. Publish only after checking the official source, required documents, applicable fees and date.
5. Add [manainfo_services] to a page.

See docs/INSTALLATION.md for detailed instructions and a test checklist.

== Shortcode ==

[manainfo_services]
[manainfo_services per_page="20" language="te"]
[manainfo_services per_page="20" language="en"]
[manainfo_services per_page="10" show_search="no"]
[manainfo_services per_page="10" language="te"]

The language attribute selects Telugu (`te`), English (`en`) or bilingual (`both`) titles and descriptions. The plugin does not automatically translate content. If a localized field is empty, it falls back to the legacy shared title or content.

== Disclaimer ==

This is an independent information resource and is not affiliated with any government department. Verify current requirements with the relevant official department or portal. Do not store Aadhaar numbers, passwords, OTPs, bank details or other sensitive personal information in service entries.

== Changelog ==

= 0.5.0 =
* Add hierarchical service categories and a public category filter.
* Show categories on service cards and retain category selection in pagination.
* Add real WordPress integration tests using a temporary MySQL-backed test site.

= 0.4.0 =
* Add separate Telugu and English title and description fields.
* Render Telugu, English or bilingual service content with legacy fallback.
* Extend keyword search to both language-specific metadata fields.

= 0.3.0 =
* Add accessible previous/next pagination and unique search form identifiers.
* Bound search input, validate review dates and restrict official URLs to HTTP/HTTPS.
* Tighten REST metadata permissions to the specific service post.
* Add automated contract tests and PHP 7.4/8.3 CI checks.

= 0.2.0 =
* Expose the service content type and service metadata to authenticated WordPress editors.
* Document the live deployment and initial service directory.

= 0.1.0 =
* Initial service content type, metadata editor and shortcode.
