// AUTO-GENERATED FROM EASYMAILING OPENAPI. DO NOT EDIT BY HAND.

import type { Easymailing } from "../../client/Easymailing.js";
import type { components, operations } from "../api-types.js";
import type { Page } from "../../pagination/Page.js";
import { pathWithParams, toPage } from "./helpers.js";

export class WorkflowAnswerFieldsResource {
  constructor(
    protected readonly client: Easymailing,
    protected readonly boundParams: Record<string, string> = {},
  ) {}

  async list(query: NonNullable<operations["list_workflow_answer_fields"]["parameters"]["query"]>): Promise<Page<components["schemas"]["WorkflowAnswerField-workflow_answer_field.read"]>> {
    const result = await this.client.request<unknown>({
      method: "GET",
      path: pathWithParams("/workflow_answer_fields", {  }),
      pathTemplate: "/workflow_answer_fields",
      query: query as Record<string, string | number | boolean> | undefined,
    });
    return toPage(result);
  }

}

export function createWorkflowAnswerFieldsResource(
  client: Easymailing,
  boundParams: Record<string, string> = {},
): WorkflowAnswerFieldsResource {
  return new WorkflowAnswerFieldsResource(client, boundParams);
}
