// AUTO-GENERATED FROM EASYMAILING OPENAPI. DO NOT EDIT BY HAND.

import type { Easymailing } from "../../client/Easymailing.js";
import type { components, operations } from "../api-types.js";
import type { Page } from "../../pagination/Page.js";
import { pathWithParams, toPage } from "./helpers.js";

export class OpportunityFilterFieldsResource {
  constructor(
    protected readonly client: Easymailing,
    protected readonly boundParams: Record<string, string> = {},
  ) {}

  async list(query?: NonNullable<operations["list_opportunity_filter_fields"]["parameters"]["query"]>): Promise<Page<components["schemas"]["OpportunityFilterField-opportunity_filter_field.read"]>> {
    const result = await this.client.request<unknown>({
      method: "GET",
      path: pathWithParams("/opportunity_filter_fields", {  }),
      pathTemplate: "/opportunity_filter_fields",
      query: query as Record<string, string | number | boolean> | undefined,
    });
    return toPage(result);
  }

  async get(fieldId: string): Promise<components["schemas"]["OpportunityFilterField-opportunity_filter_field.read"]> {
    const result = await this.client.request<components["schemas"]["OpportunityFilterField-opportunity_filter_field.read"]>({
      method: "GET",
      path: pathWithParams("/opportunity_filter_fields/{fieldId}", { fieldId: fieldId }),
      pathTemplate: "/opportunity_filter_fields/{fieldId}",
    });
    return result.data;
  }

}

export function createOpportunityFilterFieldsResource(
  client: Easymailing,
  boundParams: Record<string, string> = {},
): OpportunityFilterFieldsResource {
  return new OpportunityFilterFieldsResource(client, boundParams);
}
