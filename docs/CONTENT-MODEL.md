# Service Content Model

Each service is stored as a WordPress entry in the private dashboard-managed `mana_service` content type.

| Field | Storage | Guidance |
|---|---|---|
| Service title | WordPress post title | Use a clear, recognizable service name. |
| Description | WordPress post content | Explain the service in Telugu and/or English. |
| Eligibility | `_mana_eligibility` | State requirements only when supported by an official source. |
| Required documents | `_mana_documents` | One item per line; explain conditional documents clearly. |
| Fee information | `_mana_fee` | State amount and any known fee components; do not guess. |
| Official URL | `_mana_official_url` | Prefer the exact official department or application portal URL. |
| Last verified date | `_mana_reviewed_on` | Use YYYY-MM-DD and update when the source is rechecked. |

## Editorial rules

- Use an official government source for facts that may affect a citizen's application.
- Include a review date and recheck time-sensitive information.
- Do not infer eligibility, deadlines, fee amounts, or guaranteed outcomes.
- Label third-party or editorial explanations clearly.
- Do not collect or publish personal application data, identity numbers, bank information, passwords, or OTPs.
- When Telugu and English versions differ, reconcile them against the same current official source before publishing.

## Public display

Only published service entries are displayed by the shortcode. The public output includes the title, description, populated metadata, and a general verification reminder. The custom content type itself is not publicly queryable as a standalone URL.
