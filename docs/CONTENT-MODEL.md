# Service Content Model

Each service is stored as a WordPress entry in the private dashboard-managed `mana_service` content type.

| Field | Storage | Guidance |
|---|---|---|
| Shared service title | WordPress post title | Legacy/shared fallback title. |
| Telugu service title | `_mana_title_te` | Optional Telugu title. |
| English service title | `_mana_title_en` | Optional English title. |
| Shared description | WordPress post content | Legacy/shared fallback description. |
| Telugu description | `_mana_description_te` | Optional plain-text Telugu description. |
| English description | `_mana_description_en` | Optional plain-text English description. |
| Eligibility | `_mana_eligibility` | State requirements only when supported by an official source. |
| Required documents | `_mana_documents` | One item per line; explain conditional documents clearly. |
| Fee information | `_mana_fee` | State amount and any known fee components; do not guess. |
| Official URL | `_mana_official_url` | Prefer the exact official department or application portal URL. |
| Last verified date | `_mana_reviewed_on` | Use YYYY-MM-DD and update when the source is rechecked. |

## Language selection and fallback

- `language="te"` displays the Telugu title/description fields when present; otherwise it falls back to the legacy WordPress title/content.
- `language="en"` displays the English title/description fields when present; otherwise it falls back to the legacy WordPress title/content.
- `language="both"` displays each populated language-specific title and description. If neither language-specific title or description is populated, it displays the legacy shared content.
- Existing service posts do not require a migration. Editors can translate records gradually.
- Search checks the legacy WordPress title/content and both language-specific title/description fields.
- The plugin does not machine-translate content. Editors are responsible for accurate Telugu and English wording.

## Editorial rules

- Use an official government source for facts that may affect a citizen's application.
- Include a review date and recheck time-sensitive information.
- Do not infer eligibility, deadlines, fee amounts, or guaranteed outcomes.
- Label third-party or editorial explanations clearly.
- Do not collect or publish personal application data, identity numbers, bank information, passwords, or OTPs.
- When Telugu and English versions differ, reconcile them against the same current official source before publishing.

## Public display

Only published service entries are displayed by the shortcode. The public output includes the title, description, populated metadata, and a general verification reminder. The custom content type itself is not publicly queryable as a standalone URL.
