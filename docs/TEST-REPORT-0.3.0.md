# Test Report — Version 0.3.0

## Release candidate

- Repository: https://github.com/raghavamobile/manainfo-citizen-services-toolkit
- Branch: release/0.3.0
- Plugin target version: 0.3.0
- Live website currently running before rollout: https://manainfo.com

## Changes covered

- Accessible previous/next shortcode pagination.
- Search term retained when navigating result pages.
- Unique search input IDs for multiple shortcode instances on one page.
- Search value capped at 100 characters.
- Explicit false-value handling for the show_search attribute.
- Strict YYYY-MM-DD calendar-date validation.
- HTTP/HTTPS-only official source URLs.
- REST metadata write permission checked against the specific service post.
- WordPress custom-fields support for REST-exposed registered metadata.

## Automated tests

The PHP contract test suite verifies:
- REST-enabled custom post type registration and custom-fields support.
- Registration of all five metadata fields.
- Per-object edit permission behavior.
- Valid/invalid review-date handling.
- Accepted/rejected official URL schemes.
- Presence of pagination, unique search IDs and search-input bounds in the shortcode implementation.

GitHub Actions is configured to execute PHP syntax lint and contract tests on PHP 7.4 and PHP 8.3 for pushes and pull requests. CI results for this branch must be checked before merge.

## Live rollout gate

Do not deploy this branch to the live MANAINFO site until:
1. Both PHP CI matrix jobs pass.
2. A review of the branch diff finds no regressions.
3. The existing 0.2.0 installation can be backed out by uploading its prior ZIP if needed.

After deployment, verify:
- The directory page returns HTTP 200.
- Search returns a matching record and a no-results state.
- More than one page of results produces working next/previous links.
- The search term is retained when changing pages.
- show_search="no" hides the search form.
- Existing service entries and the site's home page remain available.

## Limitations

The contract tests are lightweight tests using WordPress function stubs, not a full WordPress integration suite. They do not replace browser/device testing, a formal accessibility audit, a penetration test or a staging-site rollout. The live WordPress host did not expose a staging environment during the initial 0.2.0 deployment.