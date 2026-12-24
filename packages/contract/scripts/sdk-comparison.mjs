/**
 * Convert a fresh, in-memory OpenAPI document to the SDK consumer's viewpoint.
 * A webhook is a POST sent by Easymailing. Its JSON is an output for an SDK
 * user, so a new field is additive and losing a guaranteed field is breaking.
 * oasdiff treats every request body as input, including webhook deliveries.
 *
 * Keep the original media types, request envelope, headers and acknowledgement.
 * Use a separate comparison-only response for the delivered payload. Never
 * overwrite a response or mutate the contract used by either generator.
 */
export function forSdkComparison(spec) {
  for (const [name, webhook] of Object.entries(spec.webhooks ?? {})) {
    const post = webhook.post;
    if (!post?.requestBody) continue;
    const { content } = post.requestBody;
    if (!content || !post.responses || Object.hasOwn(post.responses, "200")) {
      throw new Error(`Cannot safely compare webhook payload for ${name}`);
    }
    post.responses["200"] = { description: "Delivered event", content };
    post.requestBody.content = Object.fromEntries(Object.keys(content).map((type) => [type, {}]));
  }
  return spec;
}
