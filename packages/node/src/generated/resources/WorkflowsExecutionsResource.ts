// AUTO-GENERATED FROM EASYMAILING OPENAPI. DO NOT EDIT BY HAND.

import type { Easymailing } from "../../client/Easymailing.js";
import type { components, operations } from "../api-types.js";
import type { Page } from "../../pagination/Page.js";
import { pathWithParams, toPage } from "./helpers.js";

export class WorkflowsExecutionsResource {
  constructor(
    protected readonly client: Easymailing,
    protected readonly boundParams: Record<string, string> = {},
  ) {}

  async list(query?: NonNullable<operations["list_workflow_executions"]["parameters"]["query"]>): Promise<Page<components["schemas"]["WorkflowExecution-workflow_execution.list"]>> {
    const result = await this.client.request<unknown>({
      method: "GET",
      path: pathWithParams("/workflows/{uuid}/executions", { uuid: this.boundParams["uuid"]! }),
      pathTemplate: "/workflows/{uuid}/executions",
      query: query as Record<string, string | number | boolean> | undefined,
    });
    return toPage(result);
  }

  async get(executionUuid: string): Promise<components["schemas"]["WorkflowExecution-workflow_execution.read"]> {
    const result = await this.client.request<components["schemas"]["WorkflowExecution-workflow_execution.read"]>({
      method: "GET",
      path: pathWithParams("/workflows/{uuid}/executions/{executionUuid}", { uuid: this.boundParams["uuid"]!, executionUuid: executionUuid }),
      pathTemplate: "/workflows/{uuid}/executions/{executionUuid}",
    });
    return result.data;
  }

}

export function createWorkflowsExecutionsResource(
  client: Easymailing,
  boundParams: Record<string, string> = {},
): WorkflowsExecutionsResource {
  return new WorkflowsExecutionsResource(client, boundParams);
}
