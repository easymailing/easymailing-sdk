<?php

// AUTO-GENERATED FROM EASYMAILING OPENAPI. DO NOT EDIT BY HAND.
// Run `composer generate` to refresh.

declare(strict_types=1);

namespace Easymailing\Sdk\Generated\Dto;

final class ExternalForm_jsonld_website_list
{
    public function __construct(
        public readonly ?string $iri = null,
        public readonly ?string $purpose = null,
        public readonly ?string $source = null,
        public readonly ?\Easymailing\Sdk\Generated\Enum\SuscriptionFormStatus $status = null,
        public readonly ?string $title = null,
        public readonly ?string $uuid = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            iri: $data['iri'] ?? null,
            purpose: $data['purpose'] ?? null,
            source: $data['source'] ?? null,
            status: isset($data['status']) ? \Easymailing\Sdk\Generated\Enum\SuscriptionFormStatus::from($data['status']) : null,
            title: $data['title'] ?? null,
            uuid: $data['uuid'] ?? null,
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
            'iri' => $this->iri,
            'purpose' => $this->purpose,
            'source' => $this->source,
            'status' => $this->status?->value,
            'title' => $this->title,
            'uuid' => $this->uuid,
        ];
    }

    public function with(mixed ...$fields): self
    {
        return new self(
            iri: array_key_exists('iri', $fields) ? $fields['iri'] : $this->iri,
            purpose: array_key_exists('purpose', $fields) ? $fields['purpose'] : $this->purpose,
            source: array_key_exists('source', $fields) ? $fields['source'] : $this->source,
            status: array_key_exists('status', $fields) ? $fields['status'] : $this->status,
            title: array_key_exists('title', $fields) ? $fields['title'] : $this->title,
            uuid: array_key_exists('uuid', $fields) ? $fields['uuid'] : $this->uuid,
        );
    }
}
