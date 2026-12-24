// AUTO-GENERATED FROM EASYMAILING OPENAPI. DO NOT EDIT BY HAND.

import type { Easymailing } from "../../client/Easymailing.js";
import type { components, operations } from "../api-types.js";
import type { Page } from "../../pagination/Page.js";
import { pathWithParams, toPage } from "./helpers.js";

export class ExternalFormsResource {
  constructor(
    protected readonly client: Easymailing,
    protected readonly boundParams: Record<string, string> = {},
  ) {}

  async list(query?: NonNullable<operations["list_external_forms"]["parameters"]["query"]>): Promise<Page<components["schemas"]["ExternalForm-website.list"]>> {
    const result = await this.client.request<unknown>({
      method: "GET",
      path: pathWithParams("/external_forms", {  }),
      pathTemplate: "/external_forms",
      query: query as Record<string, string | number | boolean> | undefined,
    });
    return toPage(result);
  }

  async create(body: components["schemas"]["ExternalForm.ExternalFormCreateInput"]): Promise<components["schemas"]["ExternalForm-website.list_website.detail"]> {
    const result = await this.client.request<components["schemas"]["ExternalForm-website.list_website.detail"]>({
      method: "POST",
      path: pathWithParams("/external_forms", {  }),
      pathTemplate: "/external_forms",
      body,
    });
    return result.data;
  }

  async get(uuid: string): Promise<components["schemas"]["ExternalForm-website.list_website.detail"]> {
    const result = await this.client.request<components["schemas"]["ExternalForm-website.list_website.detail"]>({
      method: "GET",
      path: pathWithParams("/external_forms/{uuid}", { uuid: uuid }),
      pathTemplate: "/external_forms/{uuid}",
    });
    return result.data;
  }

  async update(uuid: string, body: components["schemas"]["ExternalForm.ExternalFormUpdateInput"]): Promise<components["schemas"]["ExternalForm-website.list_website.detail"]> {
    const result = await this.client.request<components["schemas"]["ExternalForm-website.list_website.detail"]>({
      method: "PUT",
      path: pathWithParams("/external_forms/{uuid}", { uuid: uuid }),
      pathTemplate: "/external_forms/{uuid}",
      body,
    });
    return result.data;
  }

  async delete(uuid: string): Promise<void> {
    const result = await this.client.request<unknown>({
      method: "DELETE",
      path: pathWithParams("/external_forms/{uuid}", { uuid: uuid }),
      pathTemplate: "/external_forms/{uuid}",
    });
    return;
  }

  async activate(uuid: string, body: components["schemas"]["ExternalForm.ExternalFormSampleInput"]): Promise<components["schemas"]["ExternalForm-website.list_website.detail_website.key"]> {
    const result = await this.client.request<components["schemas"]["ExternalForm-website.list_website.detail_website.key"]>({
      method: "PUT",
      path: pathWithParams("/external_forms/{uuid}/actions/activate", { uuid: uuid }),
      pathTemplate: "/external_forms/{uuid}/actions/activate",
      body,
    });
    return result.data;
  }

  async pause(uuid: string, body: components["schemas"]["ExternalForm.ExternalFormRevisionInput"]): Promise<components["schemas"]["ExternalForm-website.list_website.detail"]> {
    const result = await this.client.request<components["schemas"]["ExternalForm-website.list_website.detail"]>({
      method: "PUT",
      path: pathWithParams("/external_forms/{uuid}/actions/pause", { uuid: uuid }),
      pathTemplate: "/external_forms/{uuid}/actions/pause",
      body,
    });
    return result.data;
  }

  async validate(uuid: string, body: components["schemas"]["ExternalForm.ExternalFormSampleInput"]): Promise<components["schemas"]["ExternalForm-website.sample"]> {
    const result = await this.client.request<components["schemas"]["ExternalForm-website.sample"]>({
      method: "POST",
      path: pathWithParams("/external_forms/{uuid}/actions/validate", { uuid: uuid }),
      pathTemplate: "/external_forms/{uuid}/actions/validate",
      body,
    });
    return result.data;
  }

}

export function createExternalFormsResource(
  client: Easymailing,
  boundParams: Record<string, string> = {},
): ExternalFormsResource {
  return new ExternalFormsResource(client, boundParams);
}
