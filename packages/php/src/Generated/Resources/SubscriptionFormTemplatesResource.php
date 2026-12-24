<?php

// AUTO-GENERATED FROM EASYMAILING OPENAPI. DO NOT EDIT BY HAND.

declare(strict_types=1);

namespace Easymailing\Sdk\Generated\Resources;

use Easymailing\Sdk\Pagination\Page;

final class SubscriptionFormTemplatesResource extends AbstractResource
{
    public function __construct(private readonly \Easymailing\Sdk\Easymailing $client)
    {
    }

    /**
     * @param array<string, string|int|float|bool|list<string>>|null $query
     * @return Page<\Easymailing\Sdk\Generated\Dto\SubscriptionFormTemplate_subscription_form_template_read>
     */
    public function list(?array $query = null): Page
    {
        $result = $this->client->request('GET', $this->resolvePath('/subscription_form_templates', []), query: $query, pathTemplate: '/subscription_form_templates');
        return $this->toMappedPage($result, static fn(array $item): \Easymailing\Sdk\Generated\Dto\SubscriptionFormTemplate_subscription_form_template_read => \Easymailing\Sdk\Generated\Dto\SubscriptionFormTemplate_subscription_form_template_read::fromArray($item));
    }

}
