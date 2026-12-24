// AUTO-GENERATED FROM EASYMAILING OPENAPI. DO NOT EDIT BY HAND.

import type { Easymailing } from "../../client/Easymailing.js";
import type { components, operations } from "../api-types.js";
import type { Page } from "../../pagination/Page.js";
import { pathWithParams, toPage } from "./helpers.js";

export class AccountTeamsResource {
  constructor(
    protected readonly client: Easymailing,
    protected readonly boundParams: Record<string, string> = {},
  ) {}

  async list(query?: NonNullable<operations["list_account_teams"]["parameters"]["query"]>): Promise<Page<components["schemas"]["AccountTeam-account_team.read"]>> {
    const result = await this.client.request<unknown>({
      method: "GET",
      path: pathWithParams("/account_teams", {  }),
      pathTemplate: "/account_teams",
      query: query as Record<string, string | number | boolean> | undefined,
    });
    return toPage(result);
  }

}

export function createAccountTeamsResource(
  client: Easymailing,
  boundParams: Record<string, string> = {},
): AccountTeamsResource {
  return new AccountTeamsResource(client, boundParams);
}
