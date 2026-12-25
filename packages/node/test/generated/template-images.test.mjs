import { test } from "node:test";
import assert from "node:assert/strict";
import { Easymailing, FetchTransport, ServerError } from "../../dist/index.js";
import { createMockTransport } from "../helpers/mockTransport.mjs";

const bytes = Buffer.from([0x89, 80, 78, 71, 13, 10, 26, 10, 0, 255]);

test("direct upload sends the exact byte range and an optional encoded filename", async () => {
  const requests = [];
  const transport = new FetchTransport({
    fetch: async (url, init) => {
      requests.push({ url, ...init });
      return Response.json({ url: "https://cdn.test/photo.png" }, { status: 201 });
    },
  });
  const client = new Easymailing({ apiKey: "test-key", baseUrl: "https://api.test", transport });
  const image = await client.templateImages.create(bytes.subarray(1), "Día 1+.png");
  const [request] = requests;
  assert.equal(request.method, "POST");
  assert.equal(request.url, "https://api.test/template_images");
  assert.deepEqual(Buffer.from(request.body), bytes.subarray(1));
  assert.equal(request.headers["Content-Type"], "application/octet-stream");
  assert.equal(request.headers["X-File-Name"], "D%C3%ADa%201%2B.png");
  assert.equal(request.headers["X-Auth-Token"], "test-key");
  assert.equal(request.redirect, "error");
  assert.equal(image.url, "https://cdn.test/photo.png");
  await client.templateImages.create(new Uint8Array(bytes));
  assert.equal(requests[1].headers["X-File-Name"], undefined);
});

test("a single-use link sends only the bytes and keeps the token out of events", async () => {
  const transport = createMockTransport();
  const events = [];
  const client = new Easymailing({ accessToken: "test-access", baseUrl: "https://api.test", transport, onEvent: e => events.push(e) });
  const token = "a".repeat(43);
  transport.enqueue({ status: 201, body: { url: "https://cdn.test/photo.png" } });
  await client.templateImageUploads.update(token, bytes);
  const [request] = transport.received;
  assert.equal(request.method, "PUT");
  assert.equal(request.url, "https://api.test/template_image_uploads/" + token);
  assert.deepEqual(request.bodyBytes, bytes);
  assert.equal(request.headers["Content-Type"], "application/octet-stream");
  assert.equal(request.headers.Accept, "application/json");
  assert.equal(request.headers.Authorization, undefined);
  assert.equal(request.headers["X-Auth-Token"], undefined);
  assert.equal(events.length, 2);
  assert.ok(!JSON.stringify(events).includes(token));
});

test("creating a link and importing a URL still use JSON", async () => {
  const transport = createMockTransport();
  const client = new Easymailing({ apiKey: "test-key", transport });
  transport.enqueue({ status: 201, body: { upload_method: "PUT" } });
  assert.equal((await client.templateImageUploadLinks.create({})).upload_method, "PUT");
  assert.equal(transport.received[0].body, "{}");
  transport.enqueue({ status: 201 });
  const body = { url: "https://cdn.test/photo.png", filename: null };
  await client.templateImages.import(body);
  assert.deepEqual(JSON.parse(transport.received[1].body), body);
});

test("a link is not replayed after a 503 and its token is not emitted with errors", async () => {
  const transport = createMockTransport();
  const events = [];
  const token = "b".repeat(43);
  const client = new Easymailing({ apiKey: "test-key", transport, maxRetries: 1, onEvent: e => events.push(e) });
  transport.enqueue({ status: 503, body: { detail: "Expired link " + token } });
  transport.enqueue({ status: 201 });
  await assert.rejects(client.templateImageUploads.update(token, bytes), ServerError);
  assert.equal(transport.received.length, 1);
  assert.equal(transport.received[0].headers["X-Auth-Token"], undefined);
  assert.deepEqual(events.map(e => e.type), ["request.start", "request.end"]);
  assert.ok(!JSON.stringify(events).includes(token));
});

test("an invalid link or file is rejected before sending anything", async () => {
  const transport = createMockTransport();
  const client = new Easymailing({ apiKey: "test-key", transport, maxRetries: 0 });
  await assert.rejects(client.templateImageUploads.update("../other", bytes), /token/i);
  await assert.rejects(client.templateImages.create(), TypeError);
  await assert.rejects(client.templateImages.create({ file: "photo" }), TypeError);
  assert.equal(transport.received.length, 0);
});
