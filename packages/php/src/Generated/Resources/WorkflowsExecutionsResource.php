<?php

// AUTO-GENERATED FROM EASYMAILING OPENAPI. DO NOT EDIT BY HAND.

declare(strict_types=1);

namespace Easymailing\Sdk\Generated\Resources;

use Easymailing\Sdk\Pagination\Page;

final class WorkflowsExecutionsResource extends AbstractResource
{
    public function __construct(
        private readonly \Easymailing\Sdk\Easymailing $client,
        /** @var array<string, string> */
        private readonly array $boundParams,
    ) {
    }

    /**
     * @param array<string, string|int|float|bool>|null $query
     * @return Page<\Easymailing\Sdk\Generated\Dto\WorkflowExecution_workflow_execution_list>
     */
    public function list(?array $query = null): Page
    {
        $result = $this->client->request('GET', $this->resolvePath('/workflows/{uuid}/executions', ['uuid' => $this->boundParams['uuid'] ?? null]), query: $query, pathTemplate: '/workflows/{uuid}/executions');
        return $this->toMappedPage($result, static fn(array $item): \Easymailing\Sdk\Generated\Dto\WorkflowExecution_workflow_execution_list => \Easymailing\Sdk\Generated\Dto\WorkflowExecution_workflow_execution_list::fromArray($item));
    }

    public function get(string $executionUuid): \Easymailing\Sdk\Generated\Dto\WorkflowExecution_workflow_execution_read
    {
        $result = $this->client->request('GET', $this->resolvePath('/workflows/{uuid}/executions/{executionUuid}', ['uuid' => $this->boundParams['uuid'] ?? null, 'executionUuid' => $executionUuid]), pathTemplate: '/workflows/{uuid}/executions/{executionUuid}');
        $data = is_array($result['data']) ? $result['data'] : [];
        return \Easymailing\Sdk\Generated\Dto\WorkflowExecution_workflow_execution_read::fromArray($data);
    }

}
