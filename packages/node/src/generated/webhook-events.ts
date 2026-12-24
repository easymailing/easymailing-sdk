// AUTO-GENERATED FROM packages/contract/webhook-events.json — DO NOT EDIT BY HAND.
// Regenerate with `pnpm --filter @easymailing/sdk generate:webhooks`.

export type KnownEventType =
  | "crm_company_created"
  | "crm_company_deleted"
  | "crm_company_updated"
  | "crm_contact_created"
  | "crm_contact_deleted"
  | "crm_contact_updated"
  | "crm_opportunity_created"
  | "crm_opportunity_deleted"
  | "crm_opportunity_stage_changed"
  | "crm_opportunity_updated"
  | "custom_automation_step"
  | "member_added_to_group"
  | "member_automation_cancelled"
  | "member_automation_completed"
  | "member_automation_started"
  | "member_campaign_bounced"
  | "member_campaign_clicked"
  | "member_campaign_complained"
  | "member_campaign_delivered"
  | "member_campaign_opened"
  | "member_removed_from_group"
  | "member_sms_bounced"
  | "member_sms_clicked"
  | "member_sms_delivered"
  | "member_sms_replied"
  | "member_sms_subscribed"
  | "member_sms_unsubscribed"
  | "member_subscribed"
  | "member_unsubscribed"
  | "member_whatsapp_subscribed"
  | "member_whatsapp_unsubscribed"
  ;

export interface KnownEventTypeMap {
  "crm_company_created": unknown;
  "crm_company_deleted": unknown;
  "crm_company_updated": unknown;
  "crm_contact_created": unknown;
  "crm_contact_deleted": unknown;
  "crm_contact_updated": unknown;
  "crm_opportunity_created": unknown;
  "crm_opportunity_deleted": unknown;
  "crm_opportunity_stage_changed": unknown;
  "crm_opportunity_updated": unknown;
  "custom_automation_step": unknown;
  "member_added_to_group": unknown;
  "member_automation_cancelled": unknown;
  "member_automation_completed": unknown;
  "member_automation_started": unknown;
  "member_campaign_bounced": unknown;
  "member_campaign_clicked": unknown;
  "member_campaign_complained": unknown;
  "member_campaign_delivered": unknown;
  "member_campaign_opened": unknown;
  "member_removed_from_group": unknown;
  "member_sms_bounced": unknown;
  "member_sms_clicked": unknown;
  "member_sms_delivered": unknown;
  "member_sms_replied": unknown;
  "member_sms_subscribed": unknown;
  "member_sms_unsubscribed": unknown;
  "member_subscribed": unknown;
  "member_unsubscribed": unknown;
  "member_whatsapp_subscribed": unknown;
  "member_whatsapp_unsubscribed": unknown;
}

/**
 * Discriminated webhook event narrowed by `event_type`. `data` is `unknown` for
 * now; a follow-up plan will tighten each entry of KnownEventTypeMap to a
 * concrete DTO. Unknown event_types are NOT modelled here — callers receive a
 * generic WebhookEventBase<unknown> from parseWebhookEvent in that case.
 */
export type TypedWebhookEvent = {
  [K in KnownEventType]: {
    event_type: K;
    webhook_id?: string;
    data: KnownEventTypeMap[K];
    [key: string]: unknown;
  };
}[KnownEventType];
