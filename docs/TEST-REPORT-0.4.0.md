# Test Report — Version 0.4.0

## Release candidate

- Repository: https://github.com/raghavamobile/manainfo-citizen-services-toolkit
- Branch: feature/0.4.0-bilingual-content
- Plugin target version: 0.4.0
- Live website before rollout: https://manainfo.com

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

GitHub Actions runs PHP syntax lint and the contract suite on PHP 7.4 and PHP 8.3 for pushes and pull requests.

## Rollout plan

Do not deploy to the live MANAINFO site until both PHP matrix jobs pass and the pull request is merged. Existing service entries must remain readable without any database migration.

After deployment, verify:
- The existing directory returns HTTP 200.
- `language="te"` uses a Telugu title when present and falls back for legacy records.
- `language="en"` uses an English title when present and falls back for legacy records.
- `language="both"` shows the populated language fields separately.
- Search finds a term that exists only in a Telugu metadata field.
- Search finds a term that exists only in an English metadata field.
- Existing search, pagination, no-results behavior and the homepage remain functional.

## Limitations

The contract tests use WordPress function stubs; they do not boot a complete WordPress installation. Full editor/browser testing, mobile-device testing, accessibility review and independent security review remain necessary. The initial implementation does not automatically translate content or backfill translations for old service records.