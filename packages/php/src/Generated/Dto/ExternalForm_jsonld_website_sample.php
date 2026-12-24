<?php

// AUTO-GENERATED FROM EASYMAILING OPENAPI. DO NOT EDIT BY HAND.
// Run `composer generate` to refresh.

declare(strict_types=1);

namespace Easymailing\Sdk\Generated\Dto;

final class ExternalForm_jsonld_website_sample
{
    public function __construct(
        public readonly ?string $iri = null,
        public readonly ?string $revision = null,
        /** @var array<string,mixed>|null */
        public readonly ?array $subscription_preview = null,
        public readonly ?string $uuid = null,
        public readonly ?bool $valid = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            iri: $data['iri'] ?? null,
            revision: $data['revision'] ?? null,
            subscription_preview: $data['subscription_preview'] ?? null,
            uuid: $data['uuid'] ?? null,
            valid: $data['valid'] ?? null,
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
            'iri' => $this->iri,
            'revision' => $this->revision,
            'subscription_preview' => $this->subscription_preview,
            'uuid' => $this->uuid,
            'valid' => $this->valid,
        ];
    }

    public function with(mixed ...$fields): self
    {
        return new self(
            iri: array_key_exists('iri', $fields) ? $fields['iri'] : $this->iri,
            revision: array_key_exists('revision', $fields) ? $fields['revision'] : $this->revision,
            subscription_preview: array_key_exists('subscription_preview', $fields) ? $fields['subscription_preview'] : $this->subscription_preview,
            uuid: array_key_exists('uuid', $fields) ? $fields['uuid'] : $this->uuid,
            valid: array_key_exists('valid', $fields) ? $fields['valid'] : $this->valid,
        );
    }
}
