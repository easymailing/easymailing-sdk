// AUTO-GENERATED FROM EASYMAILING OPENAPI. DO NOT EDIT BY HAND.

import type { Easymailing } from "../../client/Easymailing.js";
import type { components, operations } from "../api-types.js";
import type { Page } from "../../pagination/Page.js";
import { pathWithParams, toPage } from "./helpers.js";

export class TemplateImageUploadsResource {
  constructor(
    protected readonly client: Easymailing,
    protected readonly boundParams: Record<string, string> = {},
  ) {}

  async update(token: string, bytes: Uint8Array): Promise<components["schemas"]["TemplateImage-template_image.read"]> {
    if (typeof token !== "string" || !/^[A-Za-z0-9_-]+$/.test(token)) throw new TypeError("Invalid upload token");
    const result = await this.client.request<components["schemas"]["TemplateImage-template_image.read"]>({
      method: "PUT",
      path: pathWithParams("/template_image_uploads/{token}", { token: token }),
      pathTemplate: "/template_image_uploads/{token}",
      bodyBytes: bytes,
      singleUseLink: true,
    });
    return result.data;
  }

}

export function createTemplateImageUploadsResource(
  client: Easymailing,
  boundParams: Record<string, string> = {},
): TemplateImageUploadsResource {
  return new TemplateImageUploadsResource(client, boundParams);
}
