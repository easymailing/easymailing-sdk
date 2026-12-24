// AUTO-GENERATED FROM EASYMAILING OPENAPI. DO NOT EDIT BY HAND.

import type { Easymailing } from "../../client/Easymailing.js";
import type { components, operations } from "../api-types.js";
import type { Page } from "../../pagination/Page.js";
import { pathWithParams, toPage } from "./helpers.js";

export class FormSubmissionsResource {
  constructor(
    protected readonly client: Easymailing,
    protected readonly boundParams: Record<string, string> = {},
  ) {}

  async list(query?: NonNullable<operations["list_form_submissions"]["parameters"]["query"]>): Promise<Page<components["schemas"]["FormSubmission-submission.list"]>> {
    const result = await this.client.request<unknown>({
      method: "GET",
      path: pathWithParams("/form_submissions", {  }),
      pathTemplate: "/form_submissions",
      query: query as Record<string, string | number | boolean> | undefined,
    });
    return toPage(result);
  }

  async create(body: components["schemas"]["FormSubmission.ExternalFormDeliveryInput"]): Promise<components["schemas"]["FormSubmission-delivery.read"]> {
    const result = await this.client.request<components["schemas"]["FormSubmission-delivery.read"]>({
      method: "POST",
      path: pathWithParams("/form_submissions", {  }),
      pathTemplate: "/form_submissions",
      body,
    });
    return result.data;
  }

  async get(uuid: string): Promise<components["schemas"]["FormSubmission-submission.list_submission.read"]> {
    const result = await this.client.request<components["schemas"]["FormSubmission-submission.list_submission.read"]>({
      method: "GET",
      path: pathWithParams("/form_submissions/{uuid}", { uuid: uuid }),
      pathTemplate: "/form_submissions/{uuid}",
    });
    return result.data;
  }

  async linkContact(uuid: string, body: components["schemas"]["FormSubmission.LinkFormSubmissionContactInput"]): Promise<components["schemas"]["FormSubmission-submission.list_submission.read"]> {
    const result = await this.client.request<components["schemas"]["FormSubmission-submission.list_submission.read"]>({
      method: "POST",
      path: pathWithParams("/form_submissions/{uuid}/actions/link_contact", { uuid: uuid }),
      pathTemplate: "/form_submissions/{uuid}/actions/link_contact",
      body,
    });
    return result.data;
  }

}

export function createFormSubmissionsResource(
  client: Easymailing,
  boundParams: Record<string, string> = {},
): FormSubmissionsResource {
  return new FormSubmissionsResource(client, boundParams);
}
