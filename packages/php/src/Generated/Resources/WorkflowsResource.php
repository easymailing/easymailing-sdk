<?php

// AUTO-GENERATED FROM EASYMAILING OPENAPI. DO NOT EDIT BY HAND.

declare(strict_types=1);

namespace Easymailing\Sdk\Generated\Resources;

use Easymailing\Sdk\Pagination\Page;

final class WorkflowsResource extends AbstractResource
{
    public function __construct(private readonly \Easymailing\Sdk\Easymailing $client)
    {
    }

    /**
     * @param array<string, string|int|float|bool>|null $query
     * @return Page<\Easymailing\Sdk\Generated\Dto\Workflow_workflow_list>
     */
    public function list(?array $query = null): Page
    {
        $result = $this->client->request('GET', $this->resolvePath('/workflows', []), query: $query, pathTemplate: '/workflows');
        return $this->toMappedPage($result, static fn(array $item): \Easymailing\Sdk\Generated\Dto\Workflow_workflow_list => \Easymailing\Sdk\Generated\Dto\Workflow_workflow_list::fromArray($item));
    }

    /**
     * @param array<string, mixed>|\Easymailing\Sdk\Generated\Dto\Workflow_WorkflowCreateInput $body
     */
    public function create(array|\Easymailing\Sdk\Generated\Dto\Workflow_WorkflowCreateInput $body): \Easymailing\Sdk\Generated\Dto\Workflow_workflow_read_workflow_validation
    {
        $result = $this->client->request('POST', $this->resolvePath('/workflows', []), body: is_array($body) ? $body : $body->toArray(), pathTemplate: '/workflows');
        $data = is_array($result['data']) ? $result['data'] : [];
        return \Easymailing\Sdk\Generated\Dto\Workflow_workflow_read_workflow_validation::fromArray($data);
    }

    public function get(string $uuid): \Easymailing\Sdk\Generated\Dto\Workflow_workflow_read
    {
        $result = $this->client->request('GET', $this->resolvePath('/workflows/{uuid}', ['uuid' => $uuid]), pathTemplate: '/workflows/{uuid}');
        $data = is_array($result['data']) ? $result['data'] : [];
        return \Easymailing\Sdk\Generated\Dto\Workflow_workflow_read::fromArray($data);
    }

    /**
     * @param array<string, mixed>|\Easymailing\Sdk\Generated\Dto\Workflow_WorkflowUpdateInput $body
     */
    public function update(string $uuid, array|\Easymailing\Sdk\Generated\Dto\Workflow_WorkflowUpdateInput $body): \Easymailing\Sdk\Generated\Dto\Workflow_workflow_read_workflow_validation
    {
        $result = $this->client->request('PUT', $this->resolvePath('/workflows/{uuid}', ['uuid' => $uuid]), body: is_array($body) ? $body : $body->toArray(), pathTemplate: '/workflows/{uuid}');
        $data = is_array($result['data']) ? $result['data'] : [];
        return \Easymailing\Sdk\Generated\Dto\Workflow_workflow_read_workflow_validation::fromArray($data);
    }

    public function delete(string $uuid): void
    {
        $this->client->request('DELETE', $this->resolvePath('/workflows/{uuid}', ['uuid' => $uuid]), pathTemplate: '/workflows/{uuid}');
    }

    public function pause(string $uuid): \Easymailing\Sdk\Generated\Dto\Workflow_workflow_read
    {
        $result = $this->client->request('POST', $this->resolvePath('/workflows/{uuid}/actions/pause', ['uuid' => $uuid]), pathTemplate: '/workflows/{uuid}/actions/pause');
        $data = is_array($result['data']) ? $result['data'] : [];
        return \Easymailing\Sdk\Generated\Dto\Workflow_workflow_read::fromArray($data);
    }

    /**
     * @param array<string, mixed>|\Easymailing\Sdk\Generated\Dto\Workflow_WorkflowPublishInput $body
     */
    public function publish(string $uuid, array|\Easymailing\Sdk\Generated\Dto\Workflow_WorkflowPublishInput $body): \Easymailing\Sdk\Generated\Dto\Workflow_workflow_read
    {
        $result = $this->client->request('POST', $this->resolvePath('/workflows/{uuid}/actions/publish', ['uuid' => $uuid]), body: is_array($body) ? $body : $body->toArray(), pathTemplate: '/workflows/{uuid}/actions/publish');
        $data = is_array($result['data']) ? $result['data'] : [];
        return \Easymailing\Sdk\Generated\Dto\Workflow_workflow_read::fromArray($data);
    }

    public function resume(string $uuid): \Easymailing\Sdk\Generated\Dto\Workflow_workflow_read
    {
        $result = $this->client->request('POST', $this->resolvePath('/workflows/{uuid}/actions/resume', ['uuid' => $uuid]), pathTemplate: '/workflows/{uuid}/actions/resume');
        $data = is_array($result['data']) ? $result['data'] : [];
        return \Easymailing\Sdk\Generated\Dto\Workflow_workflow_read::fromArray($data);
    }

    public function getValidation(string $uuid): \Easymailing\Sdk\Generated\Dto\WorkflowValidation_workflow_validation_read
    {
        $result = $this->client->request('GET', $this->resolvePath('/workflows/{uuid}/validation', ['uuid' => $uuid]), pathTemplate: '/workflows/{uuid}/validation');
        $data = is_array($result['data']) ? $result['data'] : [];
        return \Easymailing\Sdk\Generated\Dto\WorkflowValidation_workflow_validation_read::fromArray($data);
    }

    /**
     * @param array<string, mixed>|\Easymailing\Sdk\Generated\Dto\Workflow_WorkflowEntryStateInput $body
     */
    public function updateEntryState(string $uuid, array|\Easymailing\Sdk\Generated\Dto\Workflow_WorkflowEntryStateInput $body): \Easymailing\Sdk\Generated\Dto\Workflow_workflow_read
    {
        $result = $this->client->request('PUT', $this->resolvePath('/workflows/{uuid}/entry_state', ['uuid' => $uuid]), body: is_array($body) ? $body : $body->toArray(), pathTemplate: '/workflows/{uuid}/entry_state');
        $data = is_array($result['data']) ? $result['data'] : [];
        return \Easymailing\Sdk\Generated\Dto\Workflow_workflow_read::fromArray($data);
    }

}
