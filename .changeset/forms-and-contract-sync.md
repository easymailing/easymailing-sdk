---
"@easymailing/sdk": minor
---

Add inquiry forms, connected website forms, form submissions and subscription form templates. The generated resources also cover the latest workflow, activity and CRM endpoints.

Use `webhooks.parseBatch(rawBody)` after verifying a delivery. It returns every event in order and exposes `event_data` through the existing `data` property. The single-event parser remains available.

Send repeated channel filters separately. TypeScript now checks mandatory query arguments such as form statistics dates. Review exhaustive switches for the new calendar, automation, activity and webhook values.
