# Installation and Testing

## Requirements

The plugin header currently declares WordPress 6.4+ and PHP 7.4+. Version 0.5.0 adds hierarchical service categories, public category filtering and bilingual service descriptions. These are the project's initial compatibility targets, not a claim that the plugin has been tested across every supported version.

## Install from source

1. Download the repository as a ZIP, or clone it.
2. Place the plugin directory at:
   `wp-content/plugins/manainfo-citizen-services-toolkit/`
3. Confirm the main file is:
   `manainfo-citizen-services-toolkit.php`
4. In WordPress Admin, open **Plugins** and activate **MANAINFO Citizen Services Toolkit**.

## Add a service entry

1. Open **Citizen Services → Add New**.
2. Enter a service title.
3. Add a description in the WordPress editor. The description can contain Telugu, English, or both.
4. Complete the Service Details panel. Add localized title/description fields for Telugu and English where available:
   - Telugu service title
   - English service title
   - Telugu description
   - English description
   - Eligibility
   - Required documents (one item per line)
   - Fee information
   - Official application URL (HTTP or HTTPS)
   - Last verified date (YYYY-MM-DD)
5. Save as Draft while reviewing; Publish only when the information and its official source have been checked.

## Display the directory

Create or edit a WordPress page and add one of these shortcodes:

```text
[manainfo_services]
[manainfo_services per_page="20"]
[manainfo_services per_page="20" language="te"]
[manainfo_services per_page="20" language="en"]
[manainfo_services per_page="10" show_search="no"]
[manainfo_services per_page="10" language="te"]
```

The `language` attribute selects Telugu (`te`), English (`en`) or bilingual (`both`) titles and descriptions. It does not translate content. If a selected language field is empty, the shortcode falls back to the legacy shared title/content. In `both` mode, populated localized fields are rendered separately. The public category dropdown filters by a hierarchical service category and is preserved across pagination. The `per_page` attribute is limited to 1–50. `show_search="no"` hides the search form. The directory uses previous/next pagination when more results are available.

## Automated checks

Run the lightweight contract tests with:

```bash
php -l manainfo-citizen-services-toolkit.php
php tests/contract-tests.php
```

For a full WordPress integration test environment, install Composer dependencies, start a disposable MySQL database, install the WordPress core test suite and run PHPUnit:

```bash
composer install
bash bin/install-wp-tests.sh wordpress_test root root 127.0.0.1 latest
composer test:integration
```

GitHub Actions runs the contract tests on PHP 7.4 and PHP 8.3, and the WordPress/MySQL integration suite on PHP 8.3. The integration suite creates disposable test posts and terms; it does not connect to the live MANAINFO website.

## Manual test checklist

Test first on a staging site, not on the live website.

- [ ] Activate and deactivate the plugin without PHP errors.
- [ ] Confirm the Citizen Services menu appears for authorized editors.
- [ ] Create, edit, save, and publish a sample service.
- [ ] Confirm metadata persists after saving and reopening the entry.
- [ ] Add the shortcode to a test page.
- [ ] Confirm only published service entries appear.
- [ ] Test keyword search, empty search results, and clear-search behavior.
- [ ] Test Telugu and English labels on desktop and mobile.
- [ ] Confirm official links open safely in a new tab.
- [ ] Test with the active theme and other installed plugins.
- [ ] Review accessibility, security, performance, and compatibility before production use.

## Deployment and live test note (2026-12-20)

Version 0.4.0 is installed and active on the live MANAINFO site. The public directory https://manainfo.com/citizen-services/ returns HTTP 200 in Telugu, English and bilingual modes. All eight published service entries have separate Telugu and English title fields. Telugu and English searches each return the Bhu Bharati listing. The directory continues to display six entries per page across two pages, and the homepage remains available.

The four localized title/description metadata fields are registered and editable. The eight existing full descriptions remain in their legacy shared content fields to preserve detailed procedures and official links; editors can add reviewed translations gradually. Empty localized fields fall back to legacy shared content. PHP syntax and contract tests passed on PHP 7.4 and PHP 8.3. A staging environment was not available, so the rollout was smoke-tested on the live site. These checks do not replace full browser/device testing, a formal accessibility audit, a complete WordPress integration test suite or an independent security review.

## Current limitations

- No automatic translation.
- No service import or government API integration.
- No user-facing application submission or document upload.
- No automated verification of government rules, fees, or URLs.
- The WordPress integration suite is an automated test environment, not a full browser/device matrix or a substitute for an independent security audit.
- No independent penetration test or full cross-browser/device test has been completed.
- The initial directory contains broad portal-level records; service-specific rules and document lists still require official-source review before being expanded.
