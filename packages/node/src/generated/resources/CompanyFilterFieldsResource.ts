// AUTO-GENERATED FROM EASYMAILING OPENAPI. DO NOT EDIT BY HAND.

import type { Easymailing } from "../../client/Easymailing.js";
import type { components, operations } from "../api-types.js";
import type { Page } from "../../pagination/Page.js";
import { pathWithParams, toPage } from "./helpers.js";
import { CompanyFilterFieldsScopedResource } from "./CompanyFilterFieldsScopedResource.js";

export class CompanyFilterFieldsCollectionResource {
  constructor(
    protected readonly client: Easymailing,
    protected readonly boundParams: Record<string, string> = {},
  ) {}

  async list(query?: NonNullable<operations["list_company_filter_fields"]["parameters"]["query"]>): Promise<Page<components["schemas"]["CompanyFilterField-company_filter_field.read"]>> {
    const result = await this.client.request<unknown>({
      method: "GET",
      path: pathWithParams("/company_filter_fields", {  }),
      pathTemplate: "/company_filter_fields",
      query: query as Record<string, string | number | boolean> | undefined,
    });
    return toPage(result);
  }

  async get(fieldId: string): Promise<components["schemas"]["CompanyFilterField-company_filter_field.read"]> {
    const result = await this.client.request<components["schemas"]["CompanyFilterField-company_filter_field.read"]>({
      method: "GET",
      path: pathWithParams("/company_filter_fields/{fieldId}", { fieldId: fieldId }),
      pathTemplate: "/company_filter_fields/{fieldId}",
    });
    return result.data;
  }

}

export type CompanyFilterFieldsResource = CompanyFilterFieldsCollectionResource & ((fieldId: string) => CompanyFilterFieldsScopedResource);

export function createCompanyFilterFieldsResource(
  client: Easymailing,
  boundParams: Record<string, string> = {},
): CompanyFilterFieldsResource {
  const collection = new CompanyFilterFieldsCollectionResource(client, boundParams);
  const callable = ((fieldId: string) =>
    new CompanyFilterFieldsScopedResource(client, fieldId)) as CompanyFilterFieldsResource;
  Object.setPrototypeOf(callable, CompanyFilterFieldsCollectionResource.prototype);
  Object.assign(callable, collection);
  return callable;
}
