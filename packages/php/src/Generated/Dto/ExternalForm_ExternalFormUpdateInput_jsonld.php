<?php

// AUTO-GENERATED FROM EASYMAILING OPENAPI. DO NOT EDIT BY HAND.
// Run `composer generate` to refresh.

declare(strict_types=1);

namespace Easymailing\Sdk\Generated\Dto;

final class ExternalForm_ExternalFormUpdateInput_jsonld
{
    public function __construct(
        /** @var list<array<string,mixed>> */
        public readonly array $fields,
        public readonly string $revision,
        public readonly string $title,
        /** @var array<string,mixed>|null */
        public readonly ?array $crm_data_policy = null,
        /** @var array<string,mixed>|null */
        public readonly ?array $subscription = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            fields: $data['fields'],
            revision: $data['revision'],
            title: $data['title'],
            crm_data_policy: $data['crm_data_policy'] ?? null,
            subscription: $data['subscription'] ?? null,
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
            'fields' => $this->fields,
            'revision' => $this->revision,
            'title' => $this->title,
            'crm_data_policy' => $this->crm_data_policy,
            'subscription' => $this->subscription,
        ];
    }

    public function with(mixed ...$fields): self
    {
        return new self(
            fields: array_key_exists('fields', $fields) ? $fields['fields'] : $this->fields,
            revision: array_key_exists('revision', $fields) ? $fields['revision'] : $this->revision,
            title: array_key_exists('title', $fields) ? $fields['title'] : $this->title,
            crm_data_policy: array_key_exists('crm_data_policy', $fields) ? $fields['crm_data_policy'] : $this->crm_data_policy,
            subscription: array_key_exists('subscription', $fields) ? $fields['subscription'] : $this->subscription,
        );
    }
}
