<?php

// AUTO-GENERATED FROM EASYMAILING OPENAPI. DO NOT EDIT BY HAND.

declare(strict_types=1);

namespace Easymailing\Sdk\Generated\Resources;

use Easymailing\Sdk\Pagination\Page;

final class InquiryFormsResource extends AbstractResource
{
    public function __construct(private readonly \Easymailing\Sdk\Easymailing $client)
    {
    }

    /**
     * @param array<string, string|int|float|bool>|null $query
     * @return Page<\Easymailing\Sdk\Generated\Dto\InquiryForm_inquiry_list>
     */
    public function list(?array $query = null): Page
    {
        $result = $this->client->request('GET', $this->resolvePath('/inquiry_forms', []), query: $query, pathTemplate: '/inquiry_forms');
        return $this->toMappedPage($result, static fn(array $item): \Easymailing\Sdk\Generated\Dto\InquiryForm_inquiry_list => \Easymailing\Sdk\Generated\Dto\InquiryForm_inquiry_list::fromArray($item));
    }

    /**
     * @param array<string, mixed>|\Easymailing\Sdk\Generated\Dto\InquiryForm_InquiryFormCreateInput $body
     */
    public function create(array|\Easymailing\Sdk\Generated\Dto\InquiryForm_InquiryFormCreateInput $body): \Easymailing\Sdk\Generated\Dto\InquiryForm_inquiry_list_inquiry_read
    {
        $result = $this->client->request('POST', $this->resolvePath('/inquiry_forms', []), body: (object) (is_array($body) ? $body : array_filter($body->toArray(), static fn($value): bool => $value !== null)), pathTemplate: '/inquiry_forms');
        $data = is_array($result['data']) ? $result['data'] : [];
        return \Easymailing\Sdk\Generated\Dto\InquiryForm_inquiry_list_inquiry_read::fromArray($data);
    }

    public function get(string $uuid): \Easymailing\Sdk\Generated\Dto\InquiryForm_inquiry_list_inquiry_read
    {
        $result = $this->client->request('GET', $this->resolvePath('/inquiry_forms/{uuid}', ['uuid' => $uuid]), pathTemplate: '/inquiry_forms/{uuid}');
        $data = is_array($result['data']) ? $result['data'] : [];
        return \Easymailing\Sdk\Generated\Dto\InquiryForm_inquiry_list_inquiry_read::fromArray($data);
    }

    /**
     * @param array<string, mixed>|\Easymailing\Sdk\Generated\Dto\InquiryForm_InquiryFormUpdateInput $body
     */
    public function update(string $uuid, array|\Easymailing\Sdk\Generated\Dto\InquiryForm_InquiryFormUpdateInput $body): \Easymailing\Sdk\Generated\Dto\InquiryForm_inquiry_list_inquiry_read
    {
        $result = $this->client->request('PUT', $this->resolvePath('/inquiry_forms/{uuid}', ['uuid' => $uuid]), body: (object) (is_array($body) ? $body : array_filter($body->toArray(), static fn($value): bool => $value !== null)), pathTemplate: '/inquiry_forms/{uuid}');
        $data = is_array($result['data']) ? $result['data'] : [];
        return \Easymailing\Sdk\Generated\Dto\InquiryForm_inquiry_list_inquiry_read::fromArray($data);
    }

    public function delete(string $uuid): void
    {
        $this->client->request('DELETE', $this->resolvePath('/inquiry_forms/{uuid}', ['uuid' => $uuid]), pathTemplate: '/inquiry_forms/{uuid}');
    }

    /**
     * @param array<string, mixed>|\Easymailing\Sdk\Generated\Dto\InquiryForm_InquiryFormDuplicateInput $body
     */
    public function duplicate(string $uuid, array|\Easymailing\Sdk\Generated\Dto\InquiryForm_InquiryFormDuplicateInput $body): \Easymailing\Sdk\Generated\Dto\InquiryForm_inquiry_list_inquiry_read
    {
        $result = $this->client->request('POST', $this->resolvePath('/inquiry_forms/{uuid}/actions/duplicate', ['uuid' => $uuid]), body: (object) (is_array($body) ? $body : array_filter($body->toArray(), static fn($value): bool => $value !== null)), pathTemplate: '/inquiry_forms/{uuid}/actions/duplicate');
        $data = is_array($result['data']) ? $result['data'] : [];
        return \Easymailing\Sdk\Generated\Dto\InquiryForm_inquiry_list_inquiry_read::fromArray($data);
    }

    public function pause(string $uuid): \Easymailing\Sdk\Generated\Dto\InquiryForm_inquiry_list_inquiry_read
    {
        $result = $this->client->request('PUT', $this->resolvePath('/inquiry_forms/{uuid}/actions/pause', ['uuid' => $uuid]), pathTemplate: '/inquiry_forms/{uuid}/actions/pause');
        $data = is_array($result['data']) ? $result['data'] : [];
        return \Easymailing\Sdk\Generated\Dto\InquiryForm_inquiry_list_inquiry_read::fromArray($data);
    }

    public function publish(string $uuid): \Easymailing\Sdk\Generated\Dto\InquiryForm_inquiry_list_inquiry_read
    {
        $result = $this->client->request('PUT', $this->resolvePath('/inquiry_forms/{uuid}/actions/publish', ['uuid' => $uuid]), pathTemplate: '/inquiry_forms/{uuid}/actions/publish');
        $data = is_array($result['data']) ? $result['data'] : [];
        return \Easymailing\Sdk\Generated\Dto\InquiryForm_inquiry_list_inquiry_read::fromArray($data);
    }

    public function resume(string $uuid): \Easymailing\Sdk\Generated\Dto\InquiryForm_inquiry_list_inquiry_read
    {
        $result = $this->client->request('PUT', $this->resolvePath('/inquiry_forms/{uuid}/actions/resume', ['uuid' => $uuid]), pathTemplate: '/inquiry_forms/{uuid}/actions/resume');
        $data = is_array($result['data']) ? $result['data'] : [];
        return \Easymailing\Sdk\Generated\Dto\InquiryForm_inquiry_list_inquiry_read::fromArray($data);
    }

    public function getStatistics(string $uuid, string $start, string $end): \Easymailing\Sdk\Generated\Dto\InquiryFormStatistics_inquiry_statistics_read
    {
        $result = $this->client->request('GET', $this->resolvePath('/inquiry_forms/{uuid}/statistics', ['uuid' => $uuid]), query: array_filter(['start' => $start, 'end' => $end], static fn($value): bool => $value !== null), pathTemplate: '/inquiry_forms/{uuid}/statistics');
        $data = is_array($result['data']) ? $result['data'] : [];
        return \Easymailing\Sdk\Generated\Dto\InquiryFormStatistics_inquiry_statistics_read::fromArray($data);
    }

    /**
     * @param array<string, mixed>|\Easymailing\Sdk\Generated\Dto\InquiryForm_SubscriptionFormPopupBehaviorInput $body
     */
    public function updatePopupBehavior(string $uuid, array|\Easymailing\Sdk\Generated\Dto\InquiryForm_SubscriptionFormPopupBehaviorInput $body): \Easymailing\Sdk\Generated\Dto\InquiryForm_inquiry_list_inquiry_read
    {
        $result = $this->client->request('PUT', $this->resolvePath('/inquiry_forms/{uuid}/popup_behavior', ['uuid' => $uuid]), body: (object) (is_array($body) ? $body : array_filter($body->toArray(), static fn($value): bool => $value !== null)), pathTemplate: '/inquiry_forms/{uuid}/popup_behavior');
        $data = is_array($result['data']) ? $result['data'] : [];
        return \Easymailing\Sdk\Generated\Dto\InquiryForm_inquiry_list_inquiry_read::fromArray($data);
    }

}
