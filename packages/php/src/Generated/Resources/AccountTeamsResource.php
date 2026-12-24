<?php

// AUTO-GENERATED FROM EASYMAILING OPENAPI. DO NOT EDIT BY HAND.

declare(strict_types=1);

namespace Easymailing\Sdk\Generated\Resources;

use Easymailing\Sdk\Pagination\Page;

final class AccountTeamsResource extends AbstractResource
{
    public function __construct(private readonly \Easymailing\Sdk\Easymailing $client)
    {
    }

    /**
     * @param array<string, string|int|float|bool>|null $query
     * @return Page<\Easymailing\Sdk\Generated\Dto\AccountTeam_account_team_read>
     */
    public function list(?array $query = null): Page
    {
        $result = $this->client->request('GET', $this->resolvePath('/account_teams', []), query: $query, pathTemplate: '/account_teams');
        return $this->toMappedPage($result, static fn(array $item): \Easymailing\Sdk\Generated\Dto\AccountTeam_account_team_read => \Easymailing\Sdk\Generated\Dto\AccountTeam_account_team_read::fromArray($item));
    }

}
