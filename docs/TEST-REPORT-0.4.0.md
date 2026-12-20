# Test Report — Version 0.4.0

## Released and deployed

- Repository: https://github.com/raghavamobile/manainfo-citizen-services-toolkit
- Merged pull request: https://github.com/raghavamobile/manainfo-citizen-services-toolkit/pull/4
- Plugin version: 0.4.0
- Live website: https://manainfo.com
- Public directory: https://manainfo.com/citizen-services/

## Changes covered

- Separate Telugu and English service titles.
- Separate Telugu and English plain-text service descriptions.
- Language selection through the existing `language` shortcode attribute (`te`, `en`, `both`).
- Fallback to the legacy WordPress title and content when localized fields are empty.
- Cross-language search against the legacy WordPress title/content and all four localized metadata fields.
- REST metadata registration for four additional localized fields with per-service edit permissions.
- Admin meta-box fields for entering and editing localized titles and descriptions.

## Automated tests

The contract test suite verifies:
- All nine service metadata fields are registered.
- Four localized metadata keys are available.
- Existing per-service REST edit permissions still apply.
- Multilingual search matches legacy title/content and all four localized fields.
- Search SQL uses prepared values.
- Search SQL remains unchanged when the multilingual query variable is absent.
- Public markup includes Telugu/English language tags and legacy fallback references.
- Existing URL validation, date validation, pagination and shortcode contract checks.

GitHub Actions passed PHP syntax lint and the contract suite on PHP 7.4 and PHP 8.3 for both the feature-branch push and the pull-request run.

## Live deployment and test results

- Plugin version 0.4.0 installed and active on MANAINFO.
- All eight published service records now have separate Telugu and English title metadata.
- The directory returns HTTP 200 in `te`, `en` and `both` modes.
- Telugu mode displays Telugu service titles; English mode displays English service titles; bilingual mode displays both.
- A Telugu search term (`భూ`) finds the Bhu Bharati listing.
- An English search term (`Bhu`) finds the same listing.
- The directory still shows six service entries per page, with pagination across the two pages.
- The public homepage remains available.
- The Directory page shortcode was restored to `language="both"` after mode testing.
- Temporary description values used for a live check were cleared after testing.

The four localized meta fields are available in the WordPress editor and REST API. The eight existing descriptions remain in their shared legacy content fields so that their detailed instructions and official links are preserved. Editors can add reviewed Telugu/English descriptions gradually.

## Limitations

The contract tests use WordPress function stubs; they do not boot a complete WordPress installation. Full editor/browser testing, mobile-device testing, accessibility review and independent security review remain necessary. The plugin does not automatically translate content. The eight initial records have bilingual titles, while description fields are available for gradual editor-reviewed translation. Existing shared descriptions are preserved as fallback.