// @ts-check
import { Easymailing, type KnownEventType } from "../../src/index.js";
import type { components } from "../../src/generated/api-types.js";

declare const em: Easymailing;

// These should compile.
em.audiences.list({ page: 1 });
em.audiences.list({ itemsPerPage: 50 });
em.mySubscription.get();
em.templateImages.create(new Uint8Array([0, 255]), "photo.png");
em.templateImageUploads.update("TOKEN", Buffer.from([0, 255]));
em.templateImageUploadLinks.create({ filename: null });
em.templateImages.import({ url: "https://cdn.example.test/photo.png", filename: null });
const plan: Awaited<ReturnType<typeof em.mySubscription.get>> = {
  capabilities: [{ key: "crm", value: false, used: 0, breakdown: [{ amount: false, expires_at: null }] }],
  sms_credits_available: 0,
};
em.audiences("AUD").members.subscribe("M", { channels: ["email"] });
em.audiences("AUD").members.addToGroup("MEMBER", "GROUP");
em.formSubmissions.create({
  form: "/external_forms/FORM",
  external_id: "submission-1",
  answers: { email: "user@example.test", subscribed: false, count: 0, topics: ["CRM", "SEO"] },
});
em.externalForms.create({
  title: "Course request",
  fields: [
    { key: "email", target: "email" },
    { key: "topics", target: "attribute", attribute: { type: "multi_enum", uuid: "fb16053e-ab86-46f6-be7a-bbed8c913e23", version: 1 } },
    { key: "requests", target: "list" },
  ],
});
em.externalForms.validate("FORM", { revision: "a".repeat(64), answers: { email: "user@example.test", topics: ["CRM"] } });
em.formSubmissions.list({ "cursor[gt]": "v1.example", needs_review: false });
em.inquiryForms.getStatistics("FORM", { start: "2026-01-01", end: "2026-01-31" });
em.subscriptionFormTemplates.list({ audience: "aud", type: "popup", "channels[]": ["email", "sms"] });
const newEvents: KnownEventType[] = ["crm_opportunity_created", "member_whatsapp_subscribed", "member_whatsapp_unsubscribed"];
const additionalValues: Pick<components["schemas"], "ActivityChannel" | "ActivityReferenceKind" | "BookingLocation" | "BookingCalendarCheckStatus" | "MeetingConferenceInput" | "MeetingWriteError" | "EmailSequenceExitReason"> = {
  ActivityChannel: "whatsapp",
  ActivityReferenceKind: "automation_workflow",
  BookingLocation: "microsoft_teams",
  BookingCalendarCheckStatus: "location_unsupported",
  MeetingConferenceInput: "microsoft_teams",
  MeetingWriteError: "send_updates_unsupported",
  EmailSequenceExitReason: "responsible_unavailable",
};

// These should not compile.
// @ts-expect-error -- an upload must include the raw image bytes
em.templateImages.create();
// @ts-expect-error -- JSON objects cannot be sent as image bytes
em.templateImageUploads.update("TOKEN", { file: "photo.png" });

// @ts-expect-error -- a retryable submission requires an external ID
em.formSubmissions.create({ form: "/external_forms/FORM", answers: { phone: "123" } });

// @ts-expect-error -- a selection is a flat list of strings
em.formSubmissions.create({ form: "/external_forms/FORM", external_id: "id", answers: { topics: ["CRM", false] } });

// @ts-expect-error -- nested answers are unsupported
em.formSubmissions.create({ form: "/external_forms/FORM", external_id: "id", answers: { nested: {} } });

// @ts-expect-error -- both statistics dates are mandatory
em.inquiryForms.getStatistics("FORM");

// @ts-expect-error -- subscription templates need an audience, a type and channels
em.subscriptionFormTemplates.list();

// @ts-expect-error -- page must be number
em.audiences.list({ page: "1" });

// @ts-expect-error -- mySubscription is a singleton, no .list()
em.mySubscription.list();

// @ts-expect-error -- members(...) requires audience scope first
em.members.subscribe("M", {});
