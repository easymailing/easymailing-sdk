import { test } from "node:test";
import assert from "node:assert/strict";
import { Easymailing } from "../../dist/index.js";
import { createMockTransport } from "../helpers/mockTransport.mjs";

function setup(credentials = { apiKey: "test-key" }) {
  const transport = createMockTransport();
  return { client: new Easymailing({ ...credentials, transport, baseUrl: "https://api.test", maxRetries: 0 }), transport };
}

test("website submissions keep the delivery key in the header and preserve typed answers", async () => {
  const { client, transport } = setup({ apiKey: "test-delivery-key" });
  const body = {
    form: "/external_forms/site", external_id: "submission-1",
    answers: { email: "example@example.test", opt_in: false, guests: 0, cost: 1.5, postal_code: "0123", start: "2028-02-29", topics: ["CRM", "SEO"] },
  };
  transport.enqueue({ status: 201, body: { status: "received", received_at: "2026-12-01T10:00:00Z" } });
  const receipt = await client.formSubmissions.create(body);
  const [request] = transport.received;
  assert.equal(request.method, "POST");
  assert.equal(request.url, "https://api.test/form_submissions");
  assert.equal(request.headers["X-Auth-Token"], "test-delivery-key");
  assert.equal(request.headers.Authorization, undefined);
  assert.deepEqual(JSON.parse(request.body), body);
  assert.equal(receipt.status, "received");
});

test("OAuth submission keeps the active revision and a separate contact link requires its own revision", async () => {
  const { client, transport } = setup({ accessToken: "test-access" });
  const revision = "a".repeat(64);
  transport.enqueue({ status: 201, body: { status: "received" } });
  await client.formSubmissions.create({
    form: "/external_forms/site", external_id: "submission-2",
    answers: { phone: "+34910000000" }, form_revision: revision,
  });
  assert.equal(transport.received[0].headers.Authorization, "Bearer test-access");
  assert.equal(transport.received[0].headers["X-Auth-Token"], undefined);
  assert.equal(JSON.parse(transport.received[0].body).form_revision, revision);
  transport.enqueue({ status: 200, body: { contact_state: "available" } });
  const link = { contact: "/contacts/contact", revision: "b".repeat(64) };
  await client.formSubmissions.linkContact("id", link);
  assert.equal(transport.received[1].url, "https://api.test/form_submissions/id/actions/link_contact");
  assert.deepEqual(JSON.parse(transport.received[1].body), link);
});

test("submissions keep opaque cursors, negative filters and nullable origin fields", async () => {
  const { client, transport } = setup();
  transport.enqueue({ body: { "hydra:member": [{ new_contact: false }], "hydra:view": { "hydra:next": "/form_submissions?cursor%5Bgt%5D=next" } } });
  const page = await client.formSubmissions.list({ "cursor[gt]": "v1.plus+/", needs_review: false });
  const params = new URL(transport.received[0].url).searchParams;
  assert.equal(params.get("cursor[gt]"), "v1.plus+/");
  assert.equal(params.get("needs_review"), "false");
  assert.equal(page.hasMore, true);
  assert.equal(page.data[0].new_contact, false);
  transport.enqueue({ body: { external_id: null, source_submitted_at: null } });
  const detail = await client.formSubmissions.get("id");
  assert.equal(detail.external_id, null);
  assert.equal(detail.source_submitted_at, null);
});

test("subscription template filters send a separate value for each selected channel", async () => {
  const { client, transport } = setup();
  transport.enqueue({ body: { "hydra:member": [] } });
  await client.subscriptionFormTemplates.list({ audience: "aud", type: "popup", "channels[]": ["email", "sms"] });
  const params = new URL(transport.received[0].url).searchParams;
  assert.deepEqual(params.getAll("channels[]"), ["email", "sms"]);
});

test("inquiry publication and website activation are separate operations", async () => {
  const { client, transport } = setup();
  transport.enqueue({ body: { title: "Inquiry" } });
  await client.inquiryForms.publish("inquiry");
  transport.enqueue({ body: { delivery_key: "test-form-key" } });
  const body = { revision: "a".repeat(64), answers: { email: "a@example.test", topics: ["CRM"] } };
  const website = await client.externalForms.activate("web", body);
  assert.equal(website.delivery_key, "test-form-key");
  assert.equal(transport.received[0].url, "https://api.test/inquiry_forms/inquiry/actions/publish");
  assert.equal(transport.received[0].body, undefined);
  assert.equal(transport.received[1].url, "https://api.test/external_forms/web/actions/activate");
  assert.deepEqual(JSON.parse(transport.received[1].body), body);
});
