<?php

// AUTO-GENERATED FROM EASYMAILING OPENAPI. DO NOT EDIT BY HAND.

declare(strict_types=1);

namespace Easymailing\Sdk\Generated\Resources;

use Easymailing\Sdk\Pagination\Page;

final class ExternalFormsResource extends AbstractResource
{
    public function __construct(private readonly \Easymailing\Sdk\Easymailing $client)
    {
    }

    /**
     * @param array<string, string|int|float|bool>|null $query
     * @return Page<\Easymailing\Sdk\Generated\Dto\ExternalForm_website_list>
     */
    public function list(?array $query = null): Page
    {
        $result = $this->client->request('GET', $this->resolvePath('/external_forms', []), query: $query, pathTemplate: '/external_forms');
        return $this->toMappedPage($result, static fn(array $item): \Easymailing\Sdk\Generated\Dto\ExternalForm_website_list => \Easymailing\Sdk\Generated\Dto\ExternalForm_website_list::fromArray($item));
    }

    /**
     * @param array<string, mixed>|\Easymailing\Sdk\Generated\Dto\ExternalForm_ExternalFormCreateInput $body
     */
    public function create(array|\Easymailing\Sdk\Generated\Dto\ExternalForm_ExternalFormCreateInput $body): \Easymailing\Sdk\Generated\Dto\ExternalForm_website_list_website_detail
    {
        $result = $this->client->request('POST', $this->resolvePath('/external_forms', []), body: (object) (is_array($body) ? $body : array_filter($body->toArray(), static fn($value): bool => $value !== null)), pathTemplate: '/external_forms');
        $data = is_array($result['data']) ? $result['data'] : [];
        return \Easymailing\Sdk\Generated\Dto\ExternalForm_website_list_website_detail::fromArray($data);
    }

    public function get(string $uuid): \Easymailing\Sdk\Generated\Dto\ExternalForm_website_list_website_detail
    {
        $result = $this->client->request('GET', $this->resolvePath('/external_forms/{uuid}', ['uuid' => $uuid]), pathTemplate: '/external_forms/{uuid}');
        $data = is_array($result['data']) ? $result['data'] : [];
        return \Easymailing\Sdk\Generated\Dto\ExternalForm_website_list_website_detail::fromArray($data);
    }

    /**
     * @param array<string, mixed>|\Easymailing\Sdk\Generated\Dto\ExternalForm_ExternalFormUpdateInput $body
     */
    public function update(string $uuid, array|\Easymailing\Sdk\Generated\Dto\ExternalForm_ExternalFormUpdateInput $body): \Easymailing\Sdk\Generated\Dto\ExternalForm_website_list_website_detail
    {
        $result = $this->client->request('PUT', $this->resolvePath('/external_forms/{uuid}', ['uuid' => $uuid]), body: (object) (is_array($body) ? $body : array_filter($body->toArray(), static fn($value): bool => $value !== null)), pathTemplate: '/external_forms/{uuid}');
        $data = is_array($result['data']) ? $result['data'] : [];
        return \Easymailing\Sdk\Generated\Dto\ExternalForm_website_list_website_detail::fromArray($data);
    }

    public function delete(string $uuid): void
    {
        $this->client->request('DELETE', $this->resolvePath('/external_forms/{uuid}', ['uuid' => $uuid]), pathTemplate: '/external_forms/{uuid}');
    }

    /**
     * @param array<string, mixed>|\Easymailing\Sdk\Generated\Dto\ExternalForm_ExternalFormSampleInput $body
     */
    public function activate(string $uuid, array|\Easymailing\Sdk\Generated\Dto\ExternalForm_ExternalFormSampleInput $body): \Easymailing\Sdk\Generated\Dto\ExternalForm_website_list_website_detail_website_key
    {
        $result = $this->client->request('PUT', $this->resolvePath('/external_forms/{uuid}/actions/activate', ['uuid' => $uuid]), body: is_array($body) ? $body : $body->toArray(), pathTemplate: '/external_forms/{uuid}/actions/activate');
        $data = is_array($result['data']) ? $result['data'] : [];
        return \Easymailing\Sdk\Generated\Dto\ExternalForm_website_list_website_detail_website_key::fromArray($data);
    }

    /**
     * @param array<string, mixed>|\Easymailing\Sdk\Generated\Dto\ExternalForm_ExternalFormRevisionInput $body
     */
    public function pause(string $uuid, array|\Easymailing\Sdk\Generated\Dto\ExternalForm_ExternalFormRevisionInput $body): \Easymailing\Sdk\Generated\Dto\ExternalForm_website_list_website_detail
    {
        $result = $this->client->request('PUT', $this->resolvePath('/external_forms/{uuid}/actions/pause', ['uuid' => $uuid]), body: is_array($body) ? $body : $body->toArray(), pathTemplate: '/external_forms/{uuid}/actions/pause');
        $data = is_array($result['data']) ? $result['data'] : [];
        return \Easymailing\Sdk\Generated\Dto\ExternalForm_website_list_website_detail::fromArray($data);
    }

    /**
     * @param array<string, mixed>|\Easymailing\Sdk\Generated\Dto\ExternalForm_ExternalFormSampleInput $body
     */
    public function validate(string $uuid, array|\Easymailing\Sdk\Generated\Dto\ExternalForm_ExternalFormSampleInput $body): \Easymailing\Sdk\Generated\Dto\ExternalForm_website_sample
    {
        $result = $this->client->request('POST', $this->resolvePath('/external_forms/{uuid}/actions/validate', ['uuid' => $uuid]), body: is_array($body) ? $body : $body->toArray(), pathTemplate: '/external_forms/{uuid}/actions/validate');
        $data = is_array($result['data']) ? $result['data'] : [];
        return \Easymailing\Sdk\Generated\Dto\ExternalForm_website_sample::fromArray($data);
    }

}
