// AUTO-GENERATED FROM EASYMAILING OPENAPI. DO NOT EDIT BY HAND.

import type { Easymailing } from "../../client/Easymailing.js";
import type { components, operations } from "../api-types.js";
import type { Page } from "../../pagination/Page.js";
import { pathWithParams, toPage } from "./helpers.js";

export class WorkflowPiecesResource {
  constructor(
    protected readonly client: Easymailing,
    protected readonly boundParams: Record<string, string> = {},
  ) {}

  async list(query?: NonNullable<operations["list_workflow_pieces"]["parameters"]["query"]>): Promise<Page<components["schemas"]["WorkflowPiece-workflow_piece.read"]>> {
    const result = await this.client.request<unknown>({
      method: "GET",
      path: pathWithParams("/workflow_pieces", {  }),
      pathTemplate: "/workflow_pieces",
      query: query as Record<string, string | number | boolean> | undefined,
    });
    return toPage(result);
  }

}

export function createWorkflowPiecesResource(
  client: Easymailing,
  boundParams: Record<string, string> = {},
): WorkflowPiecesResource {
  return new WorkflowPiecesResource(client, boundParams);
}
