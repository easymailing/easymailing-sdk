<?php

// AUTO-GENERATED FROM EASYMAILING OPENAPI. DO NOT EDIT BY HAND.
// Run `composer generate` to refresh.

declare(strict_types=1);

namespace Easymailing\Sdk\Generated\Dto;

final class FormSubmission_jsonld_delivery_read
{
    public function __construct(
        public readonly ?string $iri = null,
        public readonly ?\DateTimeImmutable $received_at = null,
        public readonly ?string $status = null,
        public readonly ?string $uuid = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            iri: $data['iri'] ?? null,
            received_at: isset($data['received_at']) ? new \DateTimeImmutable($data['received_at']) : null,
            status: $data['status'] ?? null,
            uuid: $data['uuid'] ?? null,
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
            'iri' => $this->iri,
            'received_at' => $this->received_at?->format(\DateTimeInterface::ATOM),
            'status' => $this->status,
            'uuid' => $this->uuid,
        ];
    }

    public function with(mixed ...$fields): self
    {
        return new self(
            iri: array_key_exists('iri', $fields) ? $fields['iri'] : $this->iri,
            received_at: array_key_exists('received_at', $fields) ? $fields['received_at'] : $this->received_at,
            status: array_key_exists('status', $fields) ? $fields['status'] : $this->status,
            uuid: array_key_exists('uuid', $fields) ? $fields['uuid'] : $this->uuid,
        );
    }
}
