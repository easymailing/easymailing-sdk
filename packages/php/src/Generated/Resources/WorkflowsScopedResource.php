<?php

// AUTO-GENERATED FROM EASYMAILING OPENAPI. DO NOT EDIT BY HAND.

declare(strict_types=1);

namespace Easymailing\Sdk\Generated\Resources;

final class WorkflowsScopedResource
{
    public readonly WorkflowsExecutionsResource $executions;

    public function __construct(
        \Easymailing\Sdk\Easymailing $client,
        private readonly string $uuid
    ) {
        $this->executions = new WorkflowsExecutionsResource($client, ['uuid' => $this->uuid]);
    }

}
