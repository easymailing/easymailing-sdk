// AUTO-GENERATED FROM EASYMAILING OPENAPI. DO NOT EDIT BY HAND.

import type { Easymailing } from "../../client/Easymailing.js";
import { createWorkflowsExecutionsResource, type WorkflowsExecutionsResource } from "./WorkflowsExecutionsResource.js";

export class WorkflowsScopedResource {
  public readonly executions: WorkflowsExecutionsResource;

  constructor(private readonly client: Easymailing, private readonly uuid: string) {
    this.executions = createWorkflowsExecutionsResource(client, { uuid: uuid });
  }
}
