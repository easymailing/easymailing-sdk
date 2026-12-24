// AUTO-GENERATED FROM EASYMAILING OPENAPI. DO NOT EDIT BY HAND.

import type { Easymailing } from "../../client/Easymailing.js";
import type { components, operations } from "../api-types.js";
import type { Page } from "../../pagination/Page.js";
import { pathWithParams, toPage } from "./helpers.js";

export class AiAgentsVersionsResource {
  constructor(
    protected readonly client: Easymailing,
    protected readonly boundParams: Record<string, string> = {},
  ) {}

  async list(query?: NonNullable<operations["list_ai_agent_versions"]["parameters"]["query"]>): Promise<Page<components["schemas"]["AiAgentVersion-ai_agent_version.read"]>> {
    const result = await this.client.request<unknown>({
      method: "GET",
      path: pathWithParams("/ai_agents/{uuid}/versions", { uuid: this.boundParams["uuid"]! }),
      pathTemplate: "/ai_agents/{uuid}/versions",
      query: query as Record<string, string | number | boolean> | undefined,
    });
    return toPage(result);
  }

}

export function createAiAgentsVersionsResource(
  client: Easymailing,
  boundParams: Record<string, string> = {},
): AiAgentsVersionsResource {
  return new AiAgentsVersionsResource(client, boundParams);
}
