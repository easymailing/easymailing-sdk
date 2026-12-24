// AUTO-GENERATED FROM EASYMAILING OPENAPI. DO NOT EDIT BY HAND.

import type { Easymailing } from "../../client/Easymailing.js";
import type { components, operations } from "../api-types.js";
import type { Page } from "../../pagination/Page.js";
import { pathWithParams, toPage } from "./helpers.js";

export class WorkflowRecordFilterFieldsResource {
  constructor(
    protected readonly client: Easymailing,
    protected readonly boundParams: Record<string, string> = {},
  ) {}

  async list(query: NonNullable<operations["list_workflow_record_filter_fields"]["parameters"]["query"]>): Promise<Page<components["schemas"]["WorkflowRecordFilterField-workflow_record_filter_field.read"]>> {
    const result = await this.client.request<unknown>({
      method: "GET",
      path: pathWithParams("/workflow_record_filter_fields", {  }),
      pathTemplate: "/workflow_record_filter_fields",
      query: query as Record<string, string | number | boolean> | undefined,
    });
    return toPage(result);
  }

}

export function createWorkflowRecordFilterFieldsResource(
  client: Easymailing,
  boundParams: Record<string, string> = {},
): WorkflowRecordFilterFieldsResource {
  return new WorkflowRecordFilterFieldsResource(client, boundParams);
}
