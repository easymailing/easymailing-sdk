// AUTO-GENERATED FROM EASYMAILING OPENAPI. DO NOT EDIT BY HAND.

import type { Easymailing } from "../../client/Easymailing.js";
import type { components, operations } from "../api-types.js";
import type { Page } from "../../pagination/Page.js";
import { pathWithParams, toPage } from "./helpers.js";

export class TemplateImageUploadLinksResource {
  constructor(
    protected readonly client: Easymailing,
    protected readonly boundParams: Record<string, string> = {},
  ) {}

  async create(body: components["schemas"]["TemplateImageUploadLink.CreateTemplateImageUploadLinkInput-template_image_upload_link.write"]): Promise<components["schemas"]["TemplateImageUploadLink-template_image_upload_link.read"]> {
    const result = await this.client.request<components["schemas"]["TemplateImageUploadLink-template_image_upload_link.read"]>({
      method: "POST",
      path: pathWithParams("/template_image_upload_links", {  }),
      pathTemplate: "/template_image_upload_links",
      body,
    });
    return result.data;
  }

}

export function createTemplateImageUploadLinksResource(
  client: Easymailing,
  boundParams: Record<string, string> = {},
): TemplateImageUploadLinksResource {
  return new TemplateImageUploadLinksResource(client, boundParams);
}
