# Installation and Testing

## Requirements

The plugin header currently declares WordPress 6.4+ and PHP 7.4+. Version 0.3.0 includes accessible pagination, stricter field sanitization and authenticated REST metadata permissions. These are the project's initial compatibility targets, not a claim that the plugin has been tested across every supported version.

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
4. Complete the Service Details panel:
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
```

The `language` attribute controls interface labels. It does not translate the service title or body. Editors must write and maintain bilingual service content themselves. The `per_page` attribute is limited to 1–50. `show_search="no"` hides the search form. The directory uses previous/next pagination when more results are available.

## Automated checks

Run the local contract tests with:

```bash
php -l manainfo-citizen-services-toolkit.php
php tests/contract-tests.php
```

GitHub Actions runs both checks on PHP 7.4 and PHP 8.3 for pushes and pull requests.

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

Version 0.2.0 is installed and active on the live MANAINFO site. The public page https://manainfo.com/citizen-services/ returned HTTP 200 and rendered eight published service entries. A MeeSeva keyword search returned the matching entry, and a deliberately unmatched query returned the no-results state without an HTTP error. The existing Services & Information page now links to the directory.

A staging environment was not available for this site, so these checks were performed on the live site. They verify page delivery and basic shortcode behavior, not a full browser/device matrix or independent security audit.

## Current limitations

- No automatic translation.
- No service import or government API integration.
- No user-facing application submission or document upload.
- No automated verification of government rules, fees, or URLs.
- No pagination controls in the initial shortcode.
- No independent penetration test or full cross-browser/device test has been completed.
- The initial directory contains broad portal-level records; service-specific rules and document lists still require official-source review before being expanded.
