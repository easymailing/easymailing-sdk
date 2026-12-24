# @easymailing/api-contract

Normalized OpenAPI specification for the Easymailing API. Source of truth for the SDK generators in this monorepo.

> Internal package — not published to npm. The SDK packages (`@easymailing/sdk`, `easymailing/sdk-php`) consume the generated types committed here.

## What's in here

- `openapi.json` — the normalized OpenAPI 3.1 contract.
- `openapi.previous.json` — verbatim contract shared by Node 0.5.0 (780a985) and PHP v0.7.0-alpha.0 (7f09d87).
- `php-compatibility.json` — PHP DTO names, argument order, enum identity and form input serialization rules retained across contract revisions.
- `webhook-events.json` — event catalogue derived from the OpenAPI `WebhookEventType` enum for both clients.
- `scripts/normalize.mjs` — deterministic normalization (sorted keys, sanitized hostnames, trailing newline).
- `scripts/check-breaking.mjs` — breaking-change detection via [oasdiff](https://github.com/Tufin/oasdiff).

## How the contract refreshes

The Easymailing API repository exports OpenAPI to a sync PR on relevant changes to `develop`. The `contract-sync.yml` workflow runs the root `pnpm run generate` command, tests the clients and commits generated changes to the same PR. The root command also generates resource methods, webhook catalogues and reference pages. Maintainers review and merge.

Contributors should **never edit `openapi.json` by hand** — the file is replaced wholesale on every refresh and manual edits will be lost. To propose a change to the API surface, open an issue against the upstream API.

## Local re-normalization

If you change `scripts/normalize.mjs`, re-run it against the current contract:

```bash
pnpm --filter @easymailing/api-contract normalize
```

CI fails any PR where re-running `normalize` produces a diff.

## Breaking-change detection

Use `oasdiff` 1.16.0 to match CI, or let the script use the pinned Docker image.

```bash
pnpm --filter @easymailing/api-contract check:breaking
```

The script compares the incoming contract with the released snapshot and fails on errors or a missing baseline. Refresh the snapshot from a published revision only after checking that both client releases use the same contract. For the releases above, `git show v0.7.0-alpha.0:packages/contract/openapi.json` and `git show 780a985:packages/contract/openapi.json` produce identical bytes. Never copy the incoming file over the baseline to clear a failing check.

An SDK user receives webhook bodies. The comparator therefore treats those bodies as output schemas in temporary documents. The delivery media types, request envelope, headers and acknowledgement stay in place. A new field in an open event record is additive. Removing a guaranteed output field, changing its type or adding a required field to an ordinary API request still fails the check. The generators always use the original contract.
