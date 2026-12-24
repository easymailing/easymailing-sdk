// AUTO-GENERATED FROM EASYMAILING OPENAPI. DO NOT EDIT BY HAND.

import type { Easymailing } from "../../client/Easymailing.js";
import type { components, operations } from "../api-types.js";
import type { Page } from "../../pagination/Page.js";
import { pathWithParams, toPage } from "./helpers.js";

export class CompanyFilterFieldsSuggestionsResource {
  constructor(
    protected readonly client: Easymailing,
    protected readonly boundParams: Record<string, string> = {},
  ) {}

  async list(query?: NonNullable<operations["list_company_filter_field_suggestions"]["parameters"]["query"]>): Promise<Page<components["schemas"]["CompanyFilterFieldSuggestion-company_filter_field_suggestion.read"]>> {
    const result = await this.client.request<unknown>({
      method: "GET",
      path: pathWithParams("/company_filter_fields/{fieldId}/suggestions", { fieldId: this.boundParams["fieldId"]! }),
      pathTemplate: "/company_filter_fields/{fieldId}/suggestions",
      query: query as Record<string, string | number | boolean> | undefined,
    });
    return toPage(result);
  }

}

export function createCompanyFilterFieldsSuggestionsResource(
  client: Easymailing,
  boundParams: Record<string, string> = {},
): CompanyFilterFieldsSuggestionsResource {
  return new CompanyFilterFieldsSuggestionsResource(client, boundParams);
}
