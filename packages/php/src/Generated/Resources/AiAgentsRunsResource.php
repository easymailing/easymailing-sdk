<?php

// AUTO-GENERATED FROM EASYMAILING OPENAPI. DO NOT EDIT BY HAND.

declare(strict_types=1);

namespace Easymailing\Sdk\Generated\Resources;

use Easymailing\Sdk\Pagination\Page;

final class AiAgentsRunsResource extends AbstractResource
{
    public function __construct(
        private readonly \Easymailing\Sdk\Easymailing $client,
        /** @var array<string, string> */
        private readonly array $boundParams,
    ) {
    }

    /**
     * @param array<string, string|int|float|bool>|null $query
     * @return Page<\Easymailing\Sdk\Generated\Dto\AiAgentRun_ai_agent_run_read>
     */
    public function list(?array $query = null): Page
    {
        $result = $this->client->request('GET', $this->resolvePath('/ai_agents/{uuid}/runs', ['uuid' => $this->boundParams['uuid'] ?? null]), query: $query, pathTemplate: '/ai_agents/{uuid}/runs');
        return $this->toMappedPage($result, static fn(array $item): \Easymailing\Sdk\Generated\Dto\AiAgentRun_ai_agent_run_read => \Easymailing\Sdk\Generated\Dto\AiAgentRun_ai_agent_run_read::fromArray($item));
    }

    /**
     * @param array<string, mixed>|\Easymailing\Sdk\Generated\Dto\AiAgentRun_AiAgentRunInput $body
     */
    public function create(array|\Easymailing\Sdk\Generated\Dto\AiAgentRun_AiAgentRunInput $body): \Easymailing\Sdk\Generated\Dto\AiAgentRun_ai_agent_run_read
    {
        $result = $this->client->request('POST', $this->resolvePath('/ai_agents/{uuid}/runs', ['uuid' => $this->boundParams['uuid'] ?? null]), body: is_array($body) ? $body : $body->toArray(), pathTemplate: '/ai_agents/{uuid}/runs');
        $data = is_array($result['data']) ? $result['data'] : [];
        return \Easymailing\Sdk\Generated\Dto\AiAgentRun_ai_agent_run_read::fromArray($data);
    }

    public function get(string $runUuid): \Easymailing\Sdk\Generated\Dto\AiAgentRun_ai_agent_run_read
    {
        $result = $this->client->request('GET', $this->resolvePath('/ai_agents/{uuid}/runs/{runUuid}', ['uuid' => $this->boundParams['uuid'] ?? null, 'runUuid' => $runUuid]), pathTemplate: '/ai_agents/{uuid}/runs/{runUuid}');
        $data = is_array($result['data']) ? $result['data'] : [];
        return \Easymailing\Sdk\Generated\Dto\AiAgentRun_ai_agent_run_read::fromArray($data);
    }

}
