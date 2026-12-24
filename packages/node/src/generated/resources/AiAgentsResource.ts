// AUTO-GENERATED FROM EASYMAILING OPENAPI. DO NOT EDIT BY HAND.

import type { Easymailing } from "../../client/Easymailing.js";
import type { components, operations } from "../api-types.js";
import type { Page } from "../../pagination/Page.js";
import { pathWithParams, toPage } from "./helpers.js";
import { AiAgentsScopedResource } from "./AiAgentsScopedResource.js";

export class AiAgentsCollectionResource {
  constructor(
    protected readonly client: Easymailing,
    protected readonly boundParams: Record<string, string> = {},
  ) {}

  async list(query?: NonNullable<operations["list_ai_agents"]["parameters"]["query"]>): Promise<Page<components["schemas"]["AiAgent-ai_agent.list"]>> {
    const result = await this.client.request<unknown>({
      method: "GET",
      path: pathWithParams("/ai_agents", {  }),
      pathTemplate: "/ai_agents",
      query: query as Record<string, string | number | boolean> | undefined,
    });
    return toPage(result);
  }

  async create(body: components["schemas"]["AiAgent.AiAgentCreateInput"]): Promise<components["schemas"]["AiAgent-ai_agent.read"]> {
    const result = await this.client.request<components["schemas"]["AiAgent-ai_agent.read"]>({
      method: "POST",
      path: pathWithParams("/ai_agents", {  }),
      pathTemplate: "/ai_agents",
      body,
    });
    return result.data;
  }

  async get(uuid: string): Promise<components["schemas"]["AiAgent-ai_agent.read"]> {
    const result = await this.client.request<components["schemas"]["AiAgent-ai_agent.read"]>({
      method: "GET",
      path: pathWithParams("/ai_agents/{uuid}", { uuid: uuid }),
      pathTemplate: "/ai_agents/{uuid}",
    });
    return result.data;
  }

  async update(uuid: string, body: components["schemas"]["AiAgent.AiAgentUpdateInput"]): Promise<components["schemas"]["AiAgent-ai_agent.read"]> {
    const result = await this.client.request<components["schemas"]["AiAgent-ai_agent.read"]>({
      method: "PUT",
      path: pathWithParams("/ai_agents/{uuid}", { uuid: uuid }),
      pathTemplate: "/ai_agents/{uuid}",
      body,
    });
    return result.data;
  }

  async archive(uuid: string): Promise<components["schemas"]["AiAgent-ai_agent.read"]> {
    const result = await this.client.request<components["schemas"]["AiAgent-ai_agent.read"]>({
      method: "POST",
      path: pathWithParams("/ai_agents/{uuid}/actions/archive", { uuid: uuid }),
      pathTemplate: "/ai_agents/{uuid}/actions/archive",
    });
    return result.data;
  }

  async propose(body: components["schemas"]["AiAgentProposal.AiAgentProposeInput"]): Promise<components["schemas"]["AiAgentProposal-ai_agent_proposal.read"]> {
    const result = await this.client.request<components["schemas"]["AiAgentProposal-ai_agent_proposal.read"]>({
      method: "POST",
      path: pathWithParams("/ai_agents/actions/propose", {  }),
      pathTemplate: "/ai_agents/actions/propose",
      body,
    });
    return result.data;
  }

  async publish(uuid: string): Promise<components["schemas"]["AiAgent-ai_agent.read"]> {
    const result = await this.client.request<components["schemas"]["AiAgent-ai_agent.read"]>({
      method: "POST",
      path: pathWithParams("/ai_agents/{uuid}/actions/publish", { uuid: uuid }),
      pathTemplate: "/ai_agents/{uuid}/actions/publish",
    });
    return result.data;
  }

}

export type AiAgentsResource = AiAgentsCollectionResource & ((uuid: string) => AiAgentsScopedResource);

export function createAiAgentsResource(
  client: Easymailing,
  boundParams: Record<string, string> = {},
): AiAgentsResource {
  const collection = new AiAgentsCollectionResource(client, boundParams);
  const callable = ((uuid: string) =>
    new AiAgentsScopedResource(client, uuid)) as AiAgentsResource;
  Object.setPrototypeOf(callable, AiAgentsCollectionResource.prototype);
  Object.assign(callable, collection);
  return callable;
}
