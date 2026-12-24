import { test } from "node:test";
import assert from "node:assert/strict";
import { readFileSync } from "node:fs";
import { Easymailing, MalformedWebhookError, parseWebhookEvent } from "../../dist/index.js";

const webhook = new Easymailing({ apiKey: "test-key", baseUrl: "https://api.test" }).webhooks;
const opportunity = {
  id: "/webhooks/w/webhook_events/1", date: "2026-12-01T10:00:00Z",
  event_type: "crm_opportunity_created", event_data: { record: { primary_contact_id: null } },
};

test("a delivery preserves every event and exposes the event_data contents as data", () => {
  const unknown = { ...opportunity, id: "/webhooks/w/webhook_events/2", event_type: "future", event_data: { active: false } };
  const events = webhook.parseBatch(JSON.stringify([opportunity, unknown]));
  assert.deepEqual(events, [
    { ...opportunity, data: opportunity.event_data },
    { ...unknown, data: unknown.event_data },
  ]);
  assert.deepEqual(parseWebhookEvent(JSON.stringify(opportunity)), events[0]);
  assert.throws(() => webhook.parse(JSON.stringify([opportunity])), MalformedWebhookError);
});

test("a malformed batch or one bad item fails the entire delivery", () => {
  for (const body of ["{", "{}", "[]", "null", JSON.stringify(opportunity),
    JSON.stringify([opportunity, { event_type: "missing_data" }]), JSON.stringify(Array(101).fill(opportunity))]) {
    assert.throws(() => webhook.parseBatch(body), MalformedWebhookError);
  }
  assert.equal(webhook.parseBatch(JSON.stringify(Array(100).fill(opportunity))).length, 100);
});

test("the webhook catalogue follows the public event enum", () => {
  const contract = JSON.parse(readFileSync(new URL("../../../contract/openapi.json", import.meta.url), "utf8"));
  const catalog = JSON.parse(readFileSync(new URL("../../../contract/webhook-events.json", import.meta.url), "utf8"));
  assert.deepEqual(catalog.events.map((e) => e.event_type).sort(), contract.components.schemas.WebhookEventType.enum.sort());
});
