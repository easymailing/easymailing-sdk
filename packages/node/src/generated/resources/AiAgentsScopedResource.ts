// AUTO-GENERATED FROM EASYMAILING OPENAPI. DO NOT EDIT BY HAND.

import type { Easymailing } from "../../client/Easymailing.js";
import { createAiAgentsRunsResource, type AiAgentsRunsResource } from "./AiAgentsRunsResource.js";
import { createAiAgentsVersionsResource, type AiAgentsVersionsResource } from "./AiAgentsVersionsResource.js";

export class AiAgentsScopedResource {
  public readonly runs: AiAgentsRunsResource;
  public readonly versions: AiAgentsVersionsResource;

  constructor(private readonly client: Easymailing, private readonly uuid: string) {
    this.runs = createAiAgentsRunsResource(client, { uuid: uuid });
    this.versions = createAiAgentsVersionsResource(client, { uuid: uuid });
  }
}
