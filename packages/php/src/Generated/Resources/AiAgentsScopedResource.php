<?php

// AUTO-GENERATED FROM EASYMAILING OPENAPI. DO NOT EDIT BY HAND.

declare(strict_types=1);

namespace Easymailing\Sdk\Generated\Resources;

final class AiAgentsScopedResource
{
    public readonly AiAgentsRunsResource $runs;
    public readonly AiAgentsVersionsResource $versions;

    public function __construct(
        \Easymailing\Sdk\Easymailing $client,
        private readonly string $uuid
    ) {
        $this->runs = new AiAgentsRunsResource($client, ['uuid' => $this->uuid]);
        $this->versions = new AiAgentsVersionsResource($client, ['uuid' => $this->uuid]);
    }

}
