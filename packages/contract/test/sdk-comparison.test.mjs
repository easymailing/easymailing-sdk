import { test } from "node:test";
import assert from "node:assert/strict";
import { execFileSync } from "node:child_process";
import { mkdtempSync, writeFileSync, rmSync } from "node:fs";
import { tmpdir } from "node:os";
import { join } from "node:path";
import { forSdkComparison } from "../scripts/sdk-comparison.mjs";

function contract({ webhook = true, contact = false, type = "string" } = {}) {
  const operation = {
    requestBody: {
      required: true,
      content: {
        "application/json": {
          schema: {
            type: "object",
            properties: { id: { type }, ...(contact ? { primary_contact_id: { type: ["string", "null"] } } : {}) },
            required: contact ? ["id", "primary_contact_id"] : ["id"],
          },
        },
      },
    },
    responses: { "2XX": { description: "Acknowledged" } },
  };
  return {
    openapi: "3.1.0", info: { title: "Test", version: "1" },
    paths: webhook ? {} : { "/items": { post: operation } },
    webhooks: webhook ? { changed: { post: operation } } : {},
  };
}

test("only webhook payloads change direction for SDK compatibility checks", () => {
  const input = contract({ webhook: false });
  assert.deepEqual(forSdkComparison(structuredClone(input)), input);
  const event = contract({ contact: true });
  const expected = structuredClone(event.webhooks.changed.post);
  const { requestBody, responses } = forSdkComparison(event).webhooks.changed.post;
  assert.deepEqual(responses["200"].content, expected.requestBody.content);
  assert.deepEqual(responses["2XX"], expected.responses["2XX"]);
  assert.equal(requestBody.required, true);
  assert.deepEqual(requestBody.content, { "application/json": {} });
});

test("never overwrite an existing webhook response", () => {
  const spec = contract();
  spec.webhooks.changed.post.responses["200"] = { description: "Existing response" };
  assert.throws(() => forSdkComparison(spec), /changed/);
});

// CI installs the comparator before running this suite. Generator-only workstations
// can still run the unit tests without a native binary.
let native = false;
try {
  execFileSync("oasdiff", ["--version"], { stdio: "ignore" });
  native = true;
} catch {
  // The actual check:breaking command also supports Docker.
}

test("oasdiff allows new delivery fields and blocks incompatible SDK changes", { skip: !native }, (t) => {
  const dir = mkdtempSync(join(tmpdir(), "em-contract-"));
  t.after(() => rmSync(dir, { recursive: true, force: true }));
  function changes(before, after) {
    const paths = [before, after].map((spec, i) => {
      const file = join(dir, i + ".json");
      writeFileSync(file, JSON.stringify(forSdkComparison(spec)));
      return file;
    });
    const output = execFileSync("oasdiff", ["breaking", "--format", "json", ...paths]);
    return JSON.parse(output.toString()).filter((e) => e.level === 3).map((e) => e.id);
  }

  assert.deepEqual(changes(contract(), contract({ contact: true })), []);
  assert.ok(changes(contract({ contact: true }), contract()).includes("response-required-property-removed"));
  assert.ok(changes(contract(), contract({ type: "integer" })).includes("response-property-type-changed"));
  assert.ok(changes(contract({ webhook: false }), contract({ webhook: false, contact: true }))
    .includes("new-required-request-property"));
});
