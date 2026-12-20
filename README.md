# MANAINFO Citizen Services Toolkit

An open-source WordPress toolkit for publishing practical citizen-service information in Telugu and English, initially focused on Telangana, India.

**Website:** https://manainfo.com  
**Repository:** https://github.com/raghavamobile/manainfo-citizen-services-toolkit

## Status: early alpha (0.1.0)

The repository now includes an initial WordPress plugin source file and project documentation. The plugin provides an admin-managed service content type and a public shortcode listing. It is an early development version: it has **not** yet been tested on the live MANAINFO website, audited for production deployment, or released as a stable plugin.

## Current functionality

- Adds a **Citizen Services** content type in the WordPress dashboard.
- Stores eligibility, required documents, fee information, official application URL, and last-verified date for each service.
- Provides the `[manainfo_services]` shortcode to display published service entries.
- Shows bilingual Telugu/English interface labels.
- Includes a basic keyword search and responsive card layout.
- Escapes displayed values and checks permissions/nonces when saving service metadata.

The service text itself must be entered and maintained by the site editor. The plugin does not automatically translate content or verify government rules and links.

## Installation (development/testing)

1. Download or clone this repository.
2. Copy the repository folder into `wp-content/plugins/manainfo-citizen-services-toolkit/`.
3. Activate **MANAINFO Citizen Services Toolkit** in WordPress → Plugins.
4. In the dashboard, open **Citizen Services → Add New**.
5. Add a title and description, complete the service details panel, then publish.
6. Add `[manainfo_services]` to a WordPress page to display published service entries.

See [docs/INSTALLATION.md](docs/INSTALLATION.md) for testing guidance.

## Example shortcode

```text
[manainfo_services]
[manainfo_services per_page="20" language="te"]
[manainfo_services per_page="20" language="en"]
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
