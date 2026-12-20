# Test Report — Version 0.5.0

## Release candidate

- Repository: https://github.com/raghavamobile/manainfo-citizen-services-toolkit
- Branch: feature/0.5.0-categories-integration-tests
- Plugin target version: 0.5.0
- Live MANAINFO site before rollout: https://manainfo.com

## Changes covered

- Hierarchical service taxonomy: `mana_service_category`.
- Authenticated WordPress editor category management and REST exposure.
- Public category dropdown on the `[manainfo_services]` shortcode.
- Category labels displayed on service cards.
- Category filters retained when moving between result pages.
- Separate Telugu and English descriptions retained with legacy fallback.
- Existing bilingual titles, search and pagination remain available.

## Automated tests

### Contract tests

The lightweight contract test suite covers:
- Service post type and category taxonomy registration.
- Hierarchical category configuration and REST base.
- Registered metadata and per-service REST edit permissions.
- URL/date sanitization.
- Multilingual search SQL.
- Pagination and category selector contract.

These tests run on PHP 7.4 and PHP 8.3.

### WordPress integration tests

A separate PHPUnit job starts a disposable MySQL database, installs the WordPress core test library and loads the plugin into a real WordPress test environment.

Integration tests cover:
- Service post type and category taxonomy registration.
- Localized metadata registration.
- Telugu, English and bilingual output.
- Legacy title/content fallback.
- Search against Telugu and English metadata.
- Category filtering and selected-category pagination.
- Clearing search/category parameters.

The integration job runs on PHP 8.3. The test environment is separate from the live MANAINFO site.

## Live rollout gate

Do not deploy version 0.5.0 until:
1. PHP 7.4 contract checks pass.
2. PHP 8.3 contract checks pass.
3. WordPress/MySQL integration tests pass.
4. The pull request is merged into `main`.

After deployment, verify:
- Public Citizen Services page returns HTTP 200.
- All eight services retain their bilingual descriptions and official links.
- Category dropdown lists the initial service categories.
- Each service appears under its assigned category.
- Selecting a category filters results correctly.
- Search and category filters work together.
- Category selection remains active across pagination.
- Clearing filters restores all services.
- Homepage and existing Services & Information page remain available.

## Limitations

The WordPress integration suite is an automated test environment, not a complete browser/device matrix. It does not replace mobile-device testing, accessibility review or an independent security audit. Government-service details must still be reviewed against the current official source before publication.
