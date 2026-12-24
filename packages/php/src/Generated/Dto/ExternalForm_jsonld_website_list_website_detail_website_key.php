<?php

// AUTO-GENERATED FROM EASYMAILING OPENAPI. DO NOT EDIT BY HAND.
// Run `composer generate` to refresh.

declare(strict_types=1);

namespace Easymailing\Sdk\Generated\Dto;

final class ExternalForm_jsonld_website_list_website_detail_website_key
{
    public function __construct(
        /** @var array<string,mixed>|null */
        public readonly ?array $crm_data_policy = null,
        public readonly ?string $delivery_key = null,
        /** @var list<array<string,mixed>>|null */
        public readonly ?array $fields = null,
        public readonly ?string $iri = null,
        public readonly ?string $purpose = null,
        public readonly ?string $revision = null,
        public readonly ?string $source = null,
        public readonly ?\Easymailing\Sdk\Generated\Enum\SuscriptionFormStatus $status = null,
        /** @var array<string,mixed>|null */
        public readonly ?array $subscription = null,
        public readonly ?string $title = null,
        public readonly ?string $uuid = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            crm_data_policy: $data['crm_data_policy'] ?? null,
            delivery_key: $data['delivery_key'] ?? null,
            fields: $data['fields'] ?? null,
            iri: $data['iri'] ?? null,
            purpose: $data['purpose'] ?? null,
            revision: $data['revision'] ?? null,
            source: $data['source'] ?? null,
            status: isset($data['status']) ? \Easymailing\Sdk\Generated\Enum\SuscriptionFormStatus::from($data['status']) : null,
            subscription: $data['subscription'] ?? null,
            title: $data['title'] ?? null,
            uuid: $data['uuid'] ?? null,
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
            'crm_data_policy' => $this->crm_data_policy,
            'delivery_key' => $this->delivery_key,
            'fields' => $this->fields,
            'iri' => $this->iri,
            'purpose' => $this->purpose,
            'revision' => $this->revision,
            'source' => $this->source,
            'status' => $this->status?->value,
            'subscription' => $this->subscription,
            'title' => $this->title,
            'uuid' => $this->uuid,
        ];
    }

    public function with(mixed ...$fields): self
    {
        return new self(
            crm_data_policy: array_key_exists('crm_data_policy', $fields) ? $fields['crm_data_policy'] : $this->crm_data_policy,
            delivery_key: array_key_exists('delivery_key', $fields) ? $fields['delivery_key'] : $this->delivery_key,
            fields: array_key_exists('fields', $fields) ? $fields['fields'] : $this->fields,
            iri: array_key_exists('iri', $fields) ? $fields['iri'] : $this->iri,
            purpose: array_key_exists('purpose', $fields) ? $fields['purpose'] : $this->purpose,
            revision: array_key_exists('revision', $fields) ? $fields['revision'] : $this->revision,
            source: array_key_exists('source', $fields) ? $fields['source'] : $this->source,
            status: array_key_exists('status', $fields) ? $fields['status'] : $this->status,
            subscription: array_key_exists('subscription', $fields) ? $fields['subscription'] : $this->subscription,
            title: array_key_exists('title', $fields) ? $fields['title'] : $this->title,
            uuid: array_key_exists('uuid', $fields) ? $fields['uuid'] : $this->uuid,
        );
    }
}
