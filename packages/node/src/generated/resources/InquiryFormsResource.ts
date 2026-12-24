// AUTO-GENERATED FROM EASYMAILING OPENAPI. DO NOT EDIT BY HAND.

import type { Easymailing } from "../../client/Easymailing.js";
import type { components, operations } from "../api-types.js";
import type { Page } from "../../pagination/Page.js";
import { pathWithParams, toPage } from "./helpers.js";

export class InquiryFormsResource {
  constructor(
    protected readonly client: Easymailing,
    protected readonly boundParams: Record<string, string> = {},
  ) {}

  async list(query?: NonNullable<operations["list_inquiry_forms"]["parameters"]["query"]>): Promise<Page<components["schemas"]["InquiryForm-inquiry.list"]>> {
    const result = await this.client.request<unknown>({
      method: "GET",
      path: pathWithParams("/inquiry_forms", {  }),
      pathTemplate: "/inquiry_forms",
      query: query as Record<string, string | number | boolean> | undefined,
    });
    return toPage(result);
  }

  async create(body: components["schemas"]["InquiryForm.InquiryFormCreateInput"]): Promise<components["schemas"]["InquiryForm-inquiry.list_inquiry.read"]> {
    const result = await this.client.request<components["schemas"]["InquiryForm-inquiry.list_inquiry.read"]>({
      method: "POST",
      path: pathWithParams("/inquiry_forms", {  }),
      pathTemplate: "/inquiry_forms",
      body,
    });
    return result.data;
  }

  async get(uuid: string): Promise<components["schemas"]["InquiryForm-inquiry.list_inquiry.read"]> {
    const result = await this.client.request<components["schemas"]["InquiryForm-inquiry.list_inquiry.read"]>({
      method: "GET",
      path: pathWithParams("/inquiry_forms/{uuid}", { uuid: uuid }),
      pathTemplate: "/inquiry_forms/{uuid}",
    });
    return result.data;
  }

  async update(uuid: string, body: components["schemas"]["InquiryForm.InquiryFormUpdateInput"]): Promise<components["schemas"]["InquiryForm-inquiry.list_inquiry.read"]> {
    const result = await this.client.request<components["schemas"]["InquiryForm-inquiry.list_inquiry.read"]>({
      method: "PUT",
      path: pathWithParams("/inquiry_forms/{uuid}", { uuid: uuid }),
      pathTemplate: "/inquiry_forms/{uuid}",
      body,
    });
    return result.data;
  }

  async delete(uuid: string): Promise<void> {
    const result = await this.client.request<unknown>({
      method: "DELETE",
      path: pathWithParams("/inquiry_forms/{uuid}", { uuid: uuid }),
      pathTemplate: "/inquiry_forms/{uuid}",
    });
    return;
  }

  async duplicate(uuid: string, body: components["schemas"]["InquiryForm.InquiryFormDuplicateInput"]): Promise<components["schemas"]["InquiryForm-inquiry.list_inquiry.read"]> {
    const result = await this.client.request<components["schemas"]["InquiryForm-inquiry.list_inquiry.read"]>({
      method: "POST",
      path: pathWithParams("/inquiry_forms/{uuid}/actions/duplicate", { uuid: uuid }),
      pathTemplate: "/inquiry_forms/{uuid}/actions/duplicate",
      body,
    });
    return result.data;
  }

  async pause(uuid: string): Promise<components["schemas"]["InquiryForm-inquiry.list_inquiry.read"]> {
    const result = await this.client.request<components["schemas"]["InquiryForm-inquiry.list_inquiry.read"]>({
      method: "PUT",
      path: pathWithParams("/inquiry_forms/{uuid}/actions/pause", { uuid: uuid }),
      pathTemplate: "/inquiry_forms/{uuid}/actions/pause",
    });
    return result.data;
  }

  async publish(uuid: string): Promise<components["schemas"]["InquiryForm-inquiry.list_inquiry.read"]> {
    const result = await this.client.request<components["schemas"]["InquiryForm-inquiry.list_inquiry.read"]>({
      method: "PUT",
      path: pathWithParams("/inquiry_forms/{uuid}/actions/publish", { uuid: uuid }),
      pathTemplate: "/inquiry_forms/{uuid}/actions/publish",
    });
    return result.data;
  }

  async resume(uuid: string): Promise<components["schemas"]["InquiryForm-inquiry.list_inquiry.read"]> {
    const result = await this.client.request<components["schemas"]["InquiryForm-inquiry.list_inquiry.read"]>({
      method: "PUT",
      path: pathWithParams("/inquiry_forms/{uuid}/actions/resume", { uuid: uuid }),
      pathTemplate: "/inquiry_forms/{uuid}/actions/resume",
    });
    return result.data;
  }

  async getStatistics(uuid: string, query: NonNullable<operations["get_inquiry_form_statistics"]["parameters"]["query"]>): Promise<components["schemas"]["InquiryFormStatistics-inquiry_statistics.read"]> {
    const result = await this.client.request<components["schemas"]["InquiryFormStatistics-inquiry_statistics.read"]>({
      method: "GET",
      path: pathWithParams("/inquiry_forms/{uuid}/statistics", { uuid: uuid }),
      pathTemplate: "/inquiry_forms/{uuid}/statistics",
      query: query as Record<string, string | number | boolean> | undefined,
    });
    return result.data;
  }

  async updatePopupBehavior(uuid: string, body: components["schemas"]["InquiryForm.SubscriptionFormPopupBehaviorInput"]): Promise<components["schemas"]["InquiryForm-inquiry.list_inquiry.read"]> {
    const result = await this.client.request<components["schemas"]["InquiryForm-inquiry.list_inquiry.read"]>({
      method: "PUT",
      path: pathWithParams("/inquiry_forms/{uuid}/popup_behavior", { uuid: uuid }),
      pathTemplate: "/inquiry_forms/{uuid}/popup_behavior",
      body,
    });
    return result.data;
  }

}

export function createInquiryFormsResource(
  client: Easymailing,
  boundParams: Record<string, string> = {},
): InquiryFormsResource {
  return new InquiryFormsResource(client, boundParams);
}
