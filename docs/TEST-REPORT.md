# Live Test Report — 2026-12-20

## Release under test

- Plugin: MANAINFO Citizen Services Toolkit
- Version: 0.2.0
- WordPress site: https://manainfo.com
- Public directory: https://manainfo.com/citizen-services/
- Existing landing page updated: https://manainfo.com/services/

## GitHub checks

| Check | Result |
|---|---|
| Repository visibility | Public |
| README and project docs | Published |
| GPL-3.0 license file | Published |
| PHP syntax workflow (PHP 8.3) | Passed |

## WordPress checks

| Check | Result |
|---|---|
| Plugin ZIP upload | Successful |
| Plugin version after upload | 0.2.0 |
| Plugin state | Active |
| Citizen Services custom post type | Registered and available to authenticated editor tooling |
| Published service records | 8 |
| Directory page HTTP response | 200 |
| Directory shortcode output | Eight service entries rendered |
| MeeSeva keyword query | Returned the matching MeeSeva entry |
| Deliberately unmatched keyword | Returned the no-results page state; HTTP response remained 200 |
| Existing Services & Information page | Updated with a link to the directory |
| Primary/mobile menu | Directory link added under Important Links |
| Directory structure audit | 0 missing image alt attributes, 0 empty links, 0 links-to-nowhere reported |

## Initial service entries

1. Telangana MeeSeva — https://ts.meeseva.telangana.gov.in/meeseva/home.htm
2. Bhu Bharati — https://bhubharati.telangana.gov.in/homePage?lang=en
3. Registration & Stamps Department — https://registration.telangana.gov.in/
4. ePanchayat — https://epanchayat.telangana.gov.in/
5. Telangana ePASS — https://telanganaepass.cgg.gov.in/
6. Unified Birth & Death — https://ubdmis.telangana.gov.in/
7. Telangana eMunicipal / CDMA — https://emunicipal.telangana.gov.in/
8. Income Tax e-Filing — https://www.incometax.gov.in/iec/foportal/

The records use broad descriptions and point users to the relevant official portals. The Bhu Bharati listing records that the portal showed land records updated as on 19 December 2026 when checked on 20 December 2026. The Registration & Stamps listing was updated with the portal's current Section 98/property-dues notice; the eMunicipal and ePASS descriptions were expanded to match service menus shown on their official portals. Eligibility, required documents and fees are marked as service-specific where the official source does not provide one universal rule.

## Important live-source note

The Registration & Stamps portal displays a notice effective 12 November 2026 referring to Section 98 of the Core Urban Region (Integrated Governance) Act, 2026 and release of registration documents after payment of applicable property dues. The directory entry instructs users to confirm whether this provision applies to their property and area with the department/local body.

## Limitations and remaining validation

- No staging environment was available for this site; version 0.2.0 was installed on the live site.
- No full browser/device matrix has been executed.
- No independent security penetration test or formal accessibility audit has been completed.
- The current directory has eight portal-level entries. It is not a comprehensive list of every department service.
- The plugin does not automatically verify government rules, translate content, submit citizen applications, or collect documents.
- Each service-specific eligibility, fee and document checklist should be separately reviewed against current official instructions before being added.

## Conclusion

The initial public directory and plugin are deployed and basic live checks passed. Treat version 0.2.0 as an early alpha, not a stable, fully audited production release.
