<?php

// AUTO-GENERATED FROM EASYMAILING OPENAPI. DO NOT EDIT BY HAND.

declare(strict_types=1);

namespace Easymailing\Sdk\Generated\Resources;

use Easymailing\Sdk\Pagination\Page;

final class FormSubmissionsResource extends AbstractResource
{
    public function __construct(private readonly \Easymailing\Sdk\Easymailing $client)
    {
    }

    /**
     * @param array<string, string|int|float|bool>|null $query
     * @return Page<\Easymailing\Sdk\Generated\Dto\FormSubmission_submission_list>
     */
    public function list(?array $query = null): Page
    {
        $result = $this->client->request('GET', $this->resolvePath('/form_submissions', []), query: $query, pathTemplate: '/form_submissions');
        return $this->toMappedPage($result, static fn(array $item): \Easymailing\Sdk\Generated\Dto\FormSubmission_submission_list => \Easymailing\Sdk\Generated\Dto\FormSubmission_submission_list::fromArray($item));
    }

    /**
     * @param array<string, mixed>|\Easymailing\Sdk\Generated\Dto\FormSubmission_ExternalFormDeliveryInput $body
     */
    public function create(array|\Easymailing\Sdk\Generated\Dto\FormSubmission_ExternalFormDeliveryInput $body): \Easymailing\Sdk\Generated\Dto\FormSubmission_delivery_read
    {
        $result = $this->client->request('POST', $this->resolvePath('/form_submissions', []), body: (object) (is_array($body) ? $body : array_filter($body->toArray(), static fn($value): bool => $value !== null)), pathTemplate: '/form_submissions');
        $data = is_array($result['data']) ? $result['data'] : [];
        return \Easymailing\Sdk\Generated\Dto\FormSubmission_delivery_read::fromArray($data);
    }

    public function get(string $uuid): \Easymailing\Sdk\Generated\Dto\FormSubmission_submission_list_submission_read
    {
        $result = $this->client->request('GET', $this->resolvePath('/form_submissions/{uuid}', ['uuid' => $uuid]), pathTemplate: '/form_submissions/{uuid}');
        $data = is_array($result['data']) ? $result['data'] : [];
        return \Easymailing\Sdk\Generated\Dto\FormSubmission_submission_list_submission_read::fromArray($data);
    }

    /**
     * @param array<string, mixed>|\Easymailing\Sdk\Generated\Dto\FormSubmission_LinkFormSubmissionContactInput $body
     */
    public function linkContact(string $uuid, array|\Easymailing\Sdk\Generated\Dto\FormSubmission_LinkFormSubmissionContactInput $body): \Easymailing\Sdk\Generated\Dto\FormSubmission_submission_list_submission_read
    {
        $result = $this->client->request('POST', $this->resolvePath('/form_submissions/{uuid}/actions/link_contact', ['uuid' => $uuid]), body: is_array($body) ? $body : $body->toArray(), pathTemplate: '/form_submissions/{uuid}/actions/link_contact');
        $data = is_array($result['data']) ? $result['data'] : [];
        return \Easymailing\Sdk\Generated\Dto\FormSubmission_submission_list_submission_read::fromArray($data);
    }

}
