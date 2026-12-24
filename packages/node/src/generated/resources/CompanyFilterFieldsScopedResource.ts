// AUTO-GENERATED FROM EASYMAILING OPENAPI. DO NOT EDIT BY HAND.

import type { Easymailing } from "../../client/Easymailing.js";
import { createCompanyFilterFieldsSuggestionsResource, type CompanyFilterFieldsSuggestionsResource } from "./CompanyFilterFieldsSuggestionsResource.js";

export class CompanyFilterFieldsScopedResource {
  public readonly suggestions: CompanyFilterFieldsSuggestionsResource;

  constructor(private readonly client: Easymailing, private readonly fieldId: string) {
    this.suggestions = createCompanyFilterFieldsSuggestionsResource(client, { fieldId: fieldId });
  }
}
