# MANAINFO Citizen Services Toolkit

An open-source WordPress toolkit for publishing practical citizen-service information in Telugu and English, initially focused on Telangana, India.

**Website:** https://manainfo.com  
**Repository:** https://github.com/raghavamobile/manainfo-citizen-services-toolkit

## Status: early alpha (0.2.0)

The repository includes an initial WordPress plugin source file and project documentation. Version 0.2.0 is prepared for installation on the live MANAINFO WordPress site. An initial homepage smoke check returned HTTP 200 after activation. The service-entry workflow and shortcode output still need end-to-end testing with verified service content; this is an early alpha, not a stable production release.

## Live directory

Visit the [MANAINFO Citizen Services Directory](https://manainfo.com/citizen-services/). The initial listings cover Telangana MeeSeva, Bhu Bharati, Registration & Stamps, ePanchayat, ePASS, Birth & Death Registration, eMunicipal, and the Income Tax e-Filing portal. Every listing points users to an official portal and states that requirements, fees and eligibility must be checked for the selected service.

## Live directory

Visit the [MANAINFO Citizen Services Directory](https://manainfo.com/citizen-services/). The initial listings cover Telangana MeeSeva, Bhu Bharati, Registration & Stamps, ePanchayat, ePASS, Birth & Death Registration, eMunicipal, and the Income Tax e-Filing portal. Every listing points users to an official portal and advises them to confirm service-specific requirements, fees and eligibility.

## Current functionality

- Adds a **Citizen Services** content type in the WordPress dashboard.
- Stores eligibility, required documents, fee information, official application URL, and last-verified date for each service.
- Exposes the service content type and registered service metadata through authenticated WordPress REST endpoints for authorized editors.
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
