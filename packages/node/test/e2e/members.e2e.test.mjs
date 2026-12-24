import { test } from "node:test";
import assert from "node:assert/strict";
import { audienceInput, skipIfNoE2E } from "./helpers/env.mjs";

test("E2E member creation + subscribe/unsubscribe actions", async (t) => {
  const em = skipIfNoE2E(t);
  if (!em) return;

  // Set up an isolated audience.
  const input = await audienceInput(em, "members");
  const audience = await em.audiences.create(input);
  const audienceUuid = audience.uuid;
  const email = `qa-${Date.now()}@example.com`;

  // CREATE member
  const member = await em.audiences(audienceUuid).members.create({ email }, {
    disable_double_opt_in: true, disable_welcome_email: true,
  });
  assert.equal(member.email, email);

  // GET member
  const fetched = await em.audiences(audienceUuid).members.get(member.uuid);
  assert.equal(fetched.uuid, member.uuid);

  // SUBSCRIBE action
  const subscribed = await em.audiences(audienceUuid).members.subscribe(member.uuid, { channels: ["email"] });
  assert.equal(subscribed.status, "suscriber.status.confirmed");

  // UNSUBSCRIBE action
  const unsubscribed = await em.audiences(audienceUuid).members.unsubscribe(member.uuid, { channels: ["email"] });
  assert.equal(unsubscribed.status, "suscriber.status.unsuscribed.admin");

  // Search via top-level endpoint (sdk-map mapped)
  const found = await em.members.search({ email });
  assert.ok(found.data.length >= 1, "search returns the created member");
});
