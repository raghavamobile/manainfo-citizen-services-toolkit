# MANAINFO Citizen Services Toolkit

An open-source WordPress toolkit for publishing practical citizen-service information in Telugu and English, initially focused on Telangana, India.

**Website:** https://manainfo.com  
**Repository:** https://github.com/raghavamobile/manainfo-citizen-services-toolkit

## Status: early alpha (0.5.0)

Version 0.5.0 adds bilingual service descriptions, a hierarchical Service Categories taxonomy, public category filters and a real WordPress/MySQL integration test suite. This branch must pass PHP compatibility, contract and WordPress integration tests before merge and live deployment.

## Live directory

Visit the [MANAINFO Citizen Services Directory](https://manainfo.com/citizen-services/), now showing six services per page with Previous/Next navigation. The initial listings cover Telangana MeeSeva, Bhu Bharati, Registration & Stamps, ePanchayat, ePASS, Birth & Death Registration, eMunicipal, and the Income Tax e-Filing portal. Every listing points users to an official portal and advises them to confirm service-specific requirements, fees and eligibility.

## Current functionality

- Adds a **Citizen Services** content type in the WordPress dashboard.
- Adds separate Telugu and English title and description fields for every service.
- Adds hierarchical Service Categories to organize services such as land/property, certificates, education, municipal services, taxation and citizen portals.
- Adds a public category dropdown, category labels on service cards, and category-aware pagination.
- Includes WordPress integration tests for rendering, fallback, multilingual search and category filtering.
- Keeps existing service records working by falling back to the shared WordPress title/content when translated fields are empty.
- Searches legacy content and both language-specific titles and descriptions.
- Stores eligibility, required documents, fee information, official application URL, and last-verified date for each service.
- Exposes the service content type and registered service metadata through authenticated WordPress REST endpoints for authorized editors.
- Provides the `[manainfo_services]` shortcode to display published service entries.
- Shows bilingual Telugu/English interface labels.
- Includes bounded keyword search, accessible previous/next pagination and responsive cards.
- Validates review dates and restricts official source URLs to HTTP/HTTPS.
- Uses per-service edit permissions for registered REST metadata.
- Runs PHP syntax and plugin contract checks on PHP 7.4 and 8.3.
- Runs real WordPress integration tests against a temporary MySQL-backed WordPress test site on PHP 8.3.
- Escapes displayed values and checks permissions/nonces when saving service metadata.

The service text itself must be entered and maintained by the site editor. The plugin does not automatically translate content or verify government rules and links. Editors should review both language versions against the same current official source.

## Installation (development/testing)

1. Download or clone this repository.
2. Copy the repository folder into `wp-content/plugins/manainfo-citizen-services-toolkit/`.
3. Activate **MANAINFO Citizen Services Toolkit** in WordPress → Plugins.
4. In the dashboard, open **Citizen Services → Add New**.
5. Add a title and description, complete the service details panel, then publish.
6. Add `[manainfo_services]` to a WordPress page to display published service entries.

See [docs/INSTALLATION.md](docs/INSTALLATION.md) for setup, [docs/CONTENT-MODEL.md](docs/CONTENT-MODEL.md) for service fields and categories, [docs/TEST-REPORT-0.5.0.md](docs/TEST-REPORT-0.5.0.md) for validation, and [SECURITY.md](SECURITY.md) for vulnerability reporting. Tests are in `tests/contract-tests.php` and `tests/integration/`. The WordPress plugin directory metadata is in [readme.txt](readme.txt).

## Example shortcode

```text
[manainfo_services]
[manainfo_services per_page="20" language="te"]
[manainfo_services per_page="20" language="en"]
[manainfo_services per_page="10" show_search="no"]
[manainfo_services per_page="10" language="te"]
[manainfo_services per_page="12" language="both"]

The public search form includes a category filter. Category selection is preserved when navigating between result pages.
```

## Project principles

- Publish service information with official source links and review dates.
- Keep Telugu and English content understandable and consistent.
- Do not collect Aadhaar numbers, bank details, passwords, OTPs, or other sensitive personal information.
- Avoid unsupported claims about eligibility, fees, deadlines, or government approval.

## Important disclaimer

MANAINFO is an independent information resource, not a government website and not affiliated with any government department. Service rules, fees, eligibility, document requirements, and application links can change. Users must confirm current requirements with the relevant official department or portal.

## Contributing

Read [CONTRIBUTING.md](CONTRIBUTING.md) and [docs/CONTENT-MODEL.md](docs/CONTENT-MODEL.md). Contributions that change government-service facts should cite an official source and include a verification date.

## License

Licensed under the GNU General Public License v3.0 or later. See [LICENSE](LICENSE).
