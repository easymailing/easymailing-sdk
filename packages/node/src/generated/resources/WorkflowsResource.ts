// AUTO-GENERATED FROM EASYMAILING OPENAPI. DO NOT EDIT BY HAND.

import type { Easymailing } from "../../client/Easymailing.js";
import type { components, operations } from "../api-types.js";
import type { Page } from "../../pagination/Page.js";
import { pathWithParams, toPage } from "./helpers.js";
import { WorkflowsScopedResource } from "./WorkflowsScopedResource.js";

export class WorkflowsCollectionResource {
  constructor(
    protected readonly client: Easymailing,
    protected readonly boundParams: Record<string, string> = {},
  ) {}

  async list(query?: NonNullable<operations["list_workflows"]["parameters"]["query"]>): Promise<Page<components["schemas"]["Workflow-workflow.list"]>> {
    const result = await this.client.request<unknown>({
      method: "GET",
      path: pathWithParams("/workflows", {  }),
      pathTemplate: "/workflows",
      query: query as Record<string, string | number | boolean> | undefined,
    });
    return toPage(result);
  }

  async create(body: components["schemas"]["Workflow.WorkflowCreateInput"]): Promise<components["schemas"]["Workflow-workflow.read_workflow.validation"]> {
    const result = await this.client.request<components["schemas"]["Workflow-workflow.read_workflow.validation"]>({
      method: "POST",
      path: pathWithParams("/workflows", {  }),
      pathTemplate: "/workflows",
      body,
    });
    return result.data;
  }

  async get(uuid: string): Promise<components["schemas"]["Workflow-workflow.read"]> {
    const result = await this.client.request<components["schemas"]["Workflow-workflow.read"]>({
      method: "GET",
      path: pathWithParams("/workflows/{uuid}", { uuid: uuid }),
      pathTemplate: "/workflows/{uuid}",
    });
    return result.data;
  }

  async update(uuid: string, body: components["schemas"]["Workflow.WorkflowUpdateInput"]): Promise<components["schemas"]["Workflow-workflow.read_workflow.validation"]> {
    const result = await this.client.request<components["schemas"]["Workflow-workflow.read_workflow.validation"]>({
      method: "PUT",
      path: pathWithParams("/workflows/{uuid}", { uuid: uuid }),
      pathTemplate: "/workflows/{uuid}",
      body,
    });
    return result.data;
  }

  async delete(uuid: string): Promise<void> {
    const result = await this.client.request<unknown>({
      method: "DELETE",
      path: pathWithParams("/workflows/{uuid}", { uuid: uuid }),
      pathTemplate: "/workflows/{uuid}",
    });
    return;
  }

  async pause(uuid: string): Promise<components["schemas"]["Workflow-workflow.read"]> {
    const result = await this.client.request<components["schemas"]["Workflow-workflow.read"]>({
      method: "POST",
      path: pathWithParams("/workflows/{uuid}/actions/pause", { uuid: uuid }),
      pathTemplate: "/workflows/{uuid}/actions/pause",
    });
    return result.data;
  }

  async publish(uuid: string, body: components["schemas"]["Workflow.WorkflowPublishInput"]): Promise<components["schemas"]["Workflow-workflow.read"]> {
    const result = await this.client.request<components["schemas"]["Workflow-workflow.read"]>({
      method: "POST",
      path: pathWithParams("/workflows/{uuid}/actions/publish", { uuid: uuid }),
      pathTemplate: "/workflows/{uuid}/actions/publish",
      body,
    });
    return result.data;
  }

  async resume(uuid: string): Promise<components["schemas"]["Workflow-workflow.read"]> {
    const result = await this.client.request<components["schemas"]["Workflow-workflow.read"]>({
      method: "POST",
      path: pathWithParams("/workflows/{uuid}/actions/resume", { uuid: uuid }),
      pathTemplate: "/workflows/{uuid}/actions/resume",
    });
    return result.data;
  }

  async getValidation(uuid: string): Promise<components["schemas"]["WorkflowValidation-workflow_validation.read"]> {
    const result = await this.client.request<components["schemas"]["WorkflowValidation-workflow_validation.read"]>({
      method: "GET",
      path: pathWithParams("/workflows/{uuid}/validation", { uuid: uuid }),
      pathTemplate: "/workflows/{uuid}/validation",
    });
    return result.data;
  }

  async updateEntryState(uuid: string, body: components["schemas"]["Workflow.WorkflowEntryStateInput"]): Promise<components["schemas"]["Workflow-workflow.read"]> {
    const result = await this.client.request<components["schemas"]["Workflow-workflow.read"]>({
      method: "PUT",
      path: pathWithParams("/workflows/{uuid}/entry_state", { uuid: uuid }),
      pathTemplate: "/workflows/{uuid}/entry_state",
      body,
    });
    return result.data;
  }

}

export type WorkflowsResource = WorkflowsCollectionResource & ((uuid: string) => WorkflowsScopedResource);

export function createWorkflowsResource(
  client: Easymailing,
  boundParams: Record<string, string> = {},
): WorkflowsResource {
  const collection = new WorkflowsCollectionResource(client, boundParams);
  const callable = ((uuid: string) =>
    new WorkflowsScopedResource(client, uuid)) as WorkflowsResource;
  Object.setPrototypeOf(callable, WorkflowsCollectionResource.prototype);
  Object.assign(callable, collection);
  return callable;
}
