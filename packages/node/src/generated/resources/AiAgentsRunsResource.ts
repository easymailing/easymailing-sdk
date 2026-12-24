// AUTO-GENERATED FROM EASYMAILING OPENAPI. DO NOT EDIT BY HAND.

import type { Easymailing } from "../../client/Easymailing.js";
import type { components, operations } from "../api-types.js";
import type { Page } from "../../pagination/Page.js";
import { pathWithParams, toPage } from "./helpers.js";

export class AiAgentsRunsResource {
  constructor(
    protected readonly client: Easymailing,
    protected readonly boundParams: Record<string, string> = {},
  ) {}

  async list(query?: NonNullable<operations["list_ai_agent_runs"]["parameters"]["query"]>): Promise<Page<components["schemas"]["AiAgentRun-ai_agent_run.read"]>> {
    const result = await this.client.request<unknown>({
      method: "GET",
      path: pathWithParams("/ai_agents/{uuid}/runs", { uuid: this.boundParams["uuid"]! }),
      pathTemplate: "/ai_agents/{uuid}/runs",
      query: query as Record<string, string | number | boolean> | undefined,
    });
    return toPage(result);
  }

  async create(body: components["schemas"]["AiAgentRun.AiAgentRunInput"]): Promise<components["schemas"]["AiAgentRun-ai_agent_run.read"]> {
    const result = await this.client.request<components["schemas"]["AiAgentRun-ai_agent_run.read"]>({
      method: "POST",
      path: pathWithParams("/ai_agents/{uuid}/runs", { uuid: this.boundParams["uuid"]! }),
      pathTemplate: "/ai_agents/{uuid}/runs",
      body,
    });
    return result.data;
  }

  async get(runUuid: string): Promise<components["schemas"]["AiAgentRun-ai_agent_run.read"]> {
    const result = await this.client.request<components["schemas"]["AiAgentRun-ai_agent_run.read"]>({
      method: "GET",
      path: pathWithParams("/ai_agents/{uuid}/runs/{runUuid}", { uuid: this.boundParams["uuid"]!, runUuid: runUuid }),
      pathTemplate: "/ai_agents/{uuid}/runs/{runUuid}",
    });
    return result.data;
  }

}

export function createAiAgentsRunsResource(
  client: Easymailing,
  boundParams: Record<string, string> = {},
): AiAgentsRunsResource {
  return new AiAgentsRunsResource(client, boundParams);
}
