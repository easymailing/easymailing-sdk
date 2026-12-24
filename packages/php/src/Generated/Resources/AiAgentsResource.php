<?php

// AUTO-GENERATED FROM EASYMAILING OPENAPI. DO NOT EDIT BY HAND.

declare(strict_types=1);

namespace Easymailing\Sdk\Generated\Resources;

use Easymailing\Sdk\Pagination\Page;

final class AiAgentsResource extends AbstractResource
{
    public function __construct(private readonly \Easymailing\Sdk\Easymailing $client)
    {
    }

    /**
     * @param array<string, string|int|float|bool>|null $query
     * @return Page<\Easymailing\Sdk\Generated\Dto\AiAgent_ai_agent_list>
     */
    public function list(?array $query = null): Page
    {
        $result = $this->client->request('GET', $this->resolvePath('/ai_agents', []), query: $query, pathTemplate: '/ai_agents');
        return $this->toMappedPage($result, static fn(array $item): \Easymailing\Sdk\Generated\Dto\AiAgent_ai_agent_list => \Easymailing\Sdk\Generated\Dto\AiAgent_ai_agent_list::fromArray($item));
    }

    /**
     * @param array<string, mixed>|\Easymailing\Sdk\Generated\Dto\AiAgent_AiAgentCreateInput $body
     */
    public function create(array|\Easymailing\Sdk\Generated\Dto\AiAgent_AiAgentCreateInput $body): \Easymailing\Sdk\Generated\Dto\AiAgent_ai_agent_read
    {
        $result = $this->client->request('POST', $this->resolvePath('/ai_agents', []), body: is_array($body) ? $body : $body->toArray(), pathTemplate: '/ai_agents');
        $data = is_array($result['data']) ? $result['data'] : [];
        return \Easymailing\Sdk\Generated\Dto\AiAgent_ai_agent_read::fromArray($data);
    }

    public function get(string $uuid): \Easymailing\Sdk\Generated\Dto\AiAgent_ai_agent_read
    {
        $result = $this->client->request('GET', $this->resolvePath('/ai_agents/{uuid}', ['uuid' => $uuid]), pathTemplate: '/ai_agents/{uuid}');
        $data = is_array($result['data']) ? $result['data'] : [];
        return \Easymailing\Sdk\Generated\Dto\AiAgent_ai_agent_read::fromArray($data);
    }

    /**
     * @param array<string, mixed>|\Easymailing\Sdk\Generated\Dto\AiAgent_AiAgentUpdateInput $body
     */
    public function update(string $uuid, array|\Easymailing\Sdk\Generated\Dto\AiAgent_AiAgentUpdateInput $body): \Easymailing\Sdk\Generated\Dto\AiAgent_ai_agent_read
    {
        $result = $this->client->request('PUT', $this->resolvePath('/ai_agents/{uuid}', ['uuid' => $uuid]), body: is_array($body) ? $body : $body->toArray(), pathTemplate: '/ai_agents/{uuid}');
        $data = is_array($result['data']) ? $result['data'] : [];
        return \Easymailing\Sdk\Generated\Dto\AiAgent_ai_agent_read::fromArray($data);
    }

    public function archive(string $uuid): \Easymailing\Sdk\Generated\Dto\AiAgent_ai_agent_read
    {
        $result = $this->client->request('POST', $this->resolvePath('/ai_agents/{uuid}/actions/archive', ['uuid' => $uuid]), pathTemplate: '/ai_agents/{uuid}/actions/archive');
        $data = is_array($result['data']) ? $result['data'] : [];
        return \Easymailing\Sdk\Generated\Dto\AiAgent_ai_agent_read::fromArray($data);
    }

    /**
     * @param array<string, mixed>|\Easymailing\Sdk\Generated\Dto\AiAgentProposal_AiAgentProposeInput $body
     */
    public function propose(array|\Easymailing\Sdk\Generated\Dto\AiAgentProposal_AiAgentProposeInput $body): \Easymailing\Sdk\Generated\Dto\AiAgentProposal_ai_agent_proposal_read
    {
        $result = $this->client->request('POST', $this->resolvePath('/ai_agents/actions/propose', []), body: is_array($body) ? $body : $body->toArray(), pathTemplate: '/ai_agents/actions/propose');
        $data = is_array($result['data']) ? $result['data'] : [];
        return \Easymailing\Sdk\Generated\Dto\AiAgentProposal_ai_agent_proposal_read::fromArray($data);
    }

    public function publish(string $uuid): \Easymailing\Sdk\Generated\Dto\AiAgent_ai_agent_read
    {
        $result = $this->client->request('POST', $this->resolvePath('/ai_agents/{uuid}/actions/publish', ['uuid' => $uuid]), pathTemplate: '/ai_agents/{uuid}/actions/publish');
        $data = is_array($result['data']) ? $result['data'] : [];
        return \Easymailing\Sdk\Generated\Dto\AiAgent_ai_agent_read::fromArray($data);
    }

}
