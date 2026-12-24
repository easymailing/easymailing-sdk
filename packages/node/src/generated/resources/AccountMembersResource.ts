// AUTO-GENERATED FROM EASYMAILING OPENAPI. DO NOT EDIT BY HAND.

import type { Easymailing } from "../../client/Easymailing.js";
import type { components, operations } from "../api-types.js";
import type { Page } from "../../pagination/Page.js";
import { pathWithParams, toPage } from "./helpers.js";

export class AccountMembersResource {
  constructor(
    protected readonly client: Easymailing,
    protected readonly boundParams: Record<string, string> = {},
  ) {}

  async list(query?: NonNullable<operations["list_account_members"]["parameters"]["query"]>): Promise<Page<components["schemas"]["AccountMember-account_member.read"]>> {
    const result = await this.client.request<unknown>({
      method: "GET",
      path: pathWithParams("/account_members", {  }),
      pathTemplate: "/account_members",
      query: query as Record<string, string | number | boolean> | undefined,
    });
    return toPage(result);
  }

  async get(uuid: string): Promise<components["schemas"]["AccountMember-account_member.read"]> {
    const result = await this.client.request<components["schemas"]["AccountMember-account_member.read"]>({
      method: "GET",
      path: pathWithParams("/account_members/{uuid}", { uuid: uuid }),
      pathTemplate: "/account_members/{uuid}",
    });
    return result.data;
  }

}

export function createAccountMembersResource(
  client: Easymailing,
  boundParams: Record<string, string> = {},
): AccountMembersResource {
  return new AccountMembersResource(client, boundParams);
}
