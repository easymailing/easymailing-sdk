// AUTO-GENERATED FROM EASYMAILING OPENAPI. DO NOT EDIT BY HAND.

import type { Easymailing } from "../../client/Easymailing.js";
import type { components, operations } from "../api-types.js";
import type { Page } from "../../pagination/Page.js";
import { pathWithParams, toPage } from "./helpers.js";

export class TemplateImagesResource {
  constructor(
    protected readonly client: Easymailing,
    protected readonly boundParams: Record<string, string> = {},
  ) {}

  async import(body: components["schemas"]["TemplateImage.ImportTemplateImageInput-template_image.import"]): Promise<components["schemas"]["TemplateImage-template_image.read"]> {
    const result = await this.client.request<components["schemas"]["TemplateImage-template_image.read"]>({
      method: "POST",
      path: pathWithParams("/template_images/actions/import", {  }),
      pathTemplate: "/template_images/actions/import",
      body,
    });
    return result.data;
  }

  async create(bytes: Uint8Array, filename?: string): Promise<components["schemas"]["TemplateImage-template_image.read"]> {
    const result = await this.client.request<components["schemas"]["TemplateImage-template_image.read"]>({
      method: "POST",
      path: pathWithParams("/template_images", {  }),
      pathTemplate: "/template_images",
      bodyBytes: bytes,
      headers: filename === undefined ? {} : { "X-File-Name": encodeURIComponent(filename) },
    });
    return result.data;
  }

}

export function createTemplateImagesResource(
  client: Easymailing,
  boundParams: Record<string, string> = {},
): TemplateImagesResource {
  return new TemplateImagesResource(client, boundParams);
}
