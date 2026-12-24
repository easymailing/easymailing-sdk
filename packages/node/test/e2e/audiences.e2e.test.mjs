import { test } from "node:test";
import assert from "node:assert/strict";
import { audienceInput, skipIfNoE2E } from "./helpers/env.mjs";

test("E2E audience create, update and list", async (t) => {
  const em = skipIfNoE2E(t);
  if (!em) return;

  // CREATE
  const input = await audienceInput(em, "audiences");
  const created = await em.audiences.create(input);
  assert.ok(created.uuid, "create returned a UUID");
  const uuid = created.uuid;

  // GET
  const fetched = await em.audiences.get(uuid);
  assert.equal(fetched.uuid, uuid);
  assert.equal(fetched.title, created.title);

  // UPDATE
  const updated = await em.audiences.update(uuid, { ...input, description: "Updated by SDK E2E suite" });
  assert.equal(updated.description, "Updated by SDK E2E suite");

  // LIST contains it
  const page = await em.audiences.list({ itemsPerPage: 100 });
  assert.ok(page.data.some((a) => a.uuid === uuid), "list contains the created audience");
});
