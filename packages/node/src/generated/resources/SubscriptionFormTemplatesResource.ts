// AUTO-GENERATED FROM EASYMAILING OPENAPI. DO NOT EDIT BY HAND.

import type { Easymailing } from "../../client/Easymailing.js";
import type { components, operations } from "../api-types.js";
import type { Page } from "../../pagination/Page.js";
import { pathWithParams, toPage } from "./helpers.js";

export class SubscriptionFormTemplatesResource {
  constructor(
    protected readonly client: Easymailing,
    protected readonly boundParams: Record<string, string> = {},
  ) {}

  async list(query: NonNullable<operations["list_subscription_form_templates"]["parameters"]["query"]>): Promise<Page<components["schemas"]["SubscriptionFormTemplate-subscription_form_template.read"]>> {
    const result = await this.client.request<unknown>({
      method: "GET",
      path: pathWithParams("/subscription_form_templates", {  }),
      pathTemplate: "/subscription_form_templates",
      query,
    });
    return toPage(result);
  }

}

export function createSubscriptionFormTemplatesResource(
  client: Easymailing,
  boundParams: Record<string, string> = {},
): SubscriptionFormTemplatesResource {
  return new SubscriptionFormTemplatesResource(client, boundParams);
}
