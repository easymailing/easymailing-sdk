// AUTO-GENERATED FROM EASYMAILING OPENAPI. DO NOT EDIT BY HAND.

import type { Easymailing } from "../../client/Easymailing.js";
import type { components, operations } from "../api-types.js";
import type { Page } from "../../pagination/Page.js";
import { pathWithParams, toPage } from "./helpers.js";

export class SubscriptionFormsResource {
  constructor(
    protected readonly client: Easymailing,
    protected readonly boundParams: Record<string, string> = {},
  ) {}

  async list(query?: NonNullable<operations["list_subscription_forms"]["parameters"]["query"]>): Promise<Page<components["schemas"]["SubscriptionForm-subscription_form.list"]>> {
    const result = await this.client.request<unknown>({
      method: "GET",
      path: pathWithParams("/subscription_forms", {  }),
      pathTemplate: "/subscription_forms",
      query: query as Record<string, string | number | boolean> | undefined,
    });
    return toPage(result);
  }

  async create(body: components["schemas"]["SubscriptionForm.SubscriptionFormCreateInput"]): Promise<components["schemas"]["SubscriptionForm-subscription_form.read"]> {
    const result = await this.client.request<components["schemas"]["SubscriptionForm-subscription_form.read"]>({
      method: "POST",
      path: pathWithParams("/subscription_forms", {  }),
      pathTemplate: "/subscription_forms",
      body,
    });
    return result.data;
  }

  async get(uuid: string): Promise<components["schemas"]["SubscriptionForm-subscription_form.read"]> {
    const result = await this.client.request<components["schemas"]["SubscriptionForm-subscription_form.read"]>({
      method: "GET",
      path: pathWithParams("/subscription_forms/{uuid}", { uuid: uuid }),
      pathTemplate: "/subscription_forms/{uuid}",
    });
    return result.data;
  }

  async update(uuid: string, body: components["schemas"]["SubscriptionForm.SubscriptionFormUpdateInput"]): Promise<components["schemas"]["SubscriptionForm-subscription_form.read"]> {
    const result = await this.client.request<components["schemas"]["SubscriptionForm-subscription_form.read"]>({
      method: "PUT",
      path: pathWithParams("/subscription_forms/{uuid}", { uuid: uuid }),
      pathTemplate: "/subscription_forms/{uuid}",
      body,
    });
    return result.data;
  }

  async delete(uuid: string): Promise<void> {
    const result = await this.client.request<unknown>({
      method: "DELETE",
      path: pathWithParams("/subscription_forms/{uuid}", { uuid: uuid }),
      pathTemplate: "/subscription_forms/{uuid}",
    });
    return;
  }

  async convert(uuid: string): Promise<components["schemas"]["SubscriptionForm-subscription_form.read"]> {
    const result = await this.client.request<components["schemas"]["SubscriptionForm-subscription_form.read"]>({
      method: "PUT",
      path: pathWithParams("/subscription_forms/{uuid}/actions/convert", { uuid: uuid }),
      pathTemplate: "/subscription_forms/{uuid}/actions/convert",
    });
    return result.data;
  }

  async duplicate(uuid: string, body: components["schemas"]["SubscriptionForm.SubscriptionFormDuplicateInput"]): Promise<components["schemas"]["SubscriptionForm-subscription_form.read"]> {
    const result = await this.client.request<components["schemas"]["SubscriptionForm-subscription_form.read"]>({
      method: "POST",
      path: pathWithParams("/subscription_forms/{uuid}/actions/duplicate", { uuid: uuid }),
      pathTemplate: "/subscription_forms/{uuid}/actions/duplicate",
      body,
    });
    return result.data;
  }

  async pause(uuid: string): Promise<components["schemas"]["SubscriptionForm-subscription_form.read"]> {
    const result = await this.client.request<components["schemas"]["SubscriptionForm-subscription_form.read"]>({
      method: "PUT",
      path: pathWithParams("/subscription_forms/{uuid}/actions/pause", { uuid: uuid }),
      pathTemplate: "/subscription_forms/{uuid}/actions/pause",
    });
    return result.data;
  }

  async publish(uuid: string): Promise<components["schemas"]["SubscriptionForm-subscription_form.read"]> {
    const result = await this.client.request<components["schemas"]["SubscriptionForm-subscription_form.read"]>({
      method: "PUT",
      path: pathWithParams("/subscription_forms/{uuid}/actions/publish", { uuid: uuid }),
      pathTemplate: "/subscription_forms/{uuid}/actions/publish",
    });
    return result.data;
  }

  async resume(uuid: string): Promise<components["schemas"]["SubscriptionForm-subscription_form.read"]> {
    const result = await this.client.request<components["schemas"]["SubscriptionForm-subscription_form.read"]>({
      method: "PUT",
      path: pathWithParams("/subscription_forms/{uuid}/actions/resume", { uuid: uuid }),
      pathTemplate: "/subscription_forms/{uuid}/actions/resume",
    });
    return result.data;
  }

  async getStatistics(uuid: string, query: NonNullable<operations["get_subscription_form_statistics"]["parameters"]["query"]>): Promise<components["schemas"]["SubscriptionFormStatistics-subscription_form_statistics.read"]> {
    const result = await this.client.request<components["schemas"]["SubscriptionFormStatistics-subscription_form_statistics.read"]>({
      method: "GET",
      path: pathWithParams("/subscription_forms/{uuid}/statistics", { uuid: uuid }),
      pathTemplate: "/subscription_forms/{uuid}/statistics",
      query: query as Record<string, string | number | boolean> | undefined,
    });
    return result.data;
  }

  async updatePopupBehavior(uuid: string, body: components["schemas"]["SubscriptionForm.SubscriptionFormPopupBehaviorInput"]): Promise<components["schemas"]["SubscriptionForm-subscription_form.read"]> {
    const result = await this.client.request<components["schemas"]["SubscriptionForm-subscription_form.read"]>({
      method: "PUT",
      path: pathWithParams("/subscription_forms/{uuid}/popup_behavior", { uuid: uuid }),
      pathTemplate: "/subscription_forms/{uuid}/popup_behavior",
      body,
    });
    return result.data;
  }

}

export function createSubscriptionFormsResource(
  client: Easymailing,
  boundParams: Record<string, string> = {},
): SubscriptionFormsResource {
  return new SubscriptionFormsResource(client, boundParams);
}
