# Test Report — Version 0.3.0

## Released and deployed

- Repository: https://github.com/raghavamobile/manainfo-citizen-services-toolkit
- Merged pull request: https://github.com/raghavamobile/manainfo-citizen-services-toolkit/pull/1
- Plugin version: 0.3.0
- Live website: https://manainfo.com
- Public directory: https://manainfo.com/citizen-services/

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

GitHub Actions passed PHP syntax lint and all contract tests on both PHP 7.4 and PHP 8.3 for the release commit. The PR checks also completed successfully before merge.

## Live deployment checks

- Plugin version 0.3.0 installed and active on MANAINFO.
- Public directory page returns HTTP 200.
- Six of the eight published service entries appear on page 1; the other two appear on page 2.
- MeeSeva keyword search returns the matching listing.
- A deliberately unmatched search returns the no-results state with HTTP 200.
- A search for “Telangana” combined with page 2 preserves the query and returns the matching second-page item.
- Homepage and existing Services & Information page remain available.
- Structural scan reports 0 missing image alt attributes, 0 empty links and 0 links-to-nowhere.

## Limitations

The contract tests are lightweight tests using WordPress function stubs, not a full WordPress integration suite. They do not replace browser/device testing, a formal accessibility audit, a penetration test or a staging-site rollout. The live WordPress host did not expose a staging environment during deployment. These checks do not constitute a full browser/device matrix, WordPress integration suite, formal accessibility audit or penetration test.