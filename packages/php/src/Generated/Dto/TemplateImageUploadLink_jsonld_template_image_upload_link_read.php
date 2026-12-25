<?php

// AUTO-GENERATED FROM EASYMAILING OPENAPI. DO NOT EDIT BY HAND.
// Run `composer generate` to refresh.

declare(strict_types=1);

namespace Easymailing\Sdk\Generated\Dto;

final class TemplateImageUploadLink_jsonld_template_image_upload_link_read
{
    public function __construct(
        public readonly ?string $curl_command = null,
        public readonly ?\DateTimeImmutable $expires_at = null,
        public readonly ?string $iri = null,
        public readonly ?string $upload_method = null,
        public readonly ?string $upload_url = null,
        public readonly ?string $uuid = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            curl_command: $data['curl_command'] ?? null,
            expires_at: isset($data['expires_at']) ? new \DateTimeImmutable($data['expires_at']) : null,
            iri: $data['iri'] ?? null,
            upload_method: $data['upload_method'] ?? null,
            upload_url: $data['upload_url'] ?? null,
            uuid: $data['uuid'] ?? null,
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
            'curl_command' => $this->curl_command,
            'expires_at' => $this->expires_at?->format(\DateTimeInterface::ATOM),
            'iri' => $this->iri,
            'upload_method' => $this->upload_method,
            'upload_url' => $this->upload_url,
            'uuid' => $this->uuid,
        ];
    }

    public function with(mixed ...$fields): self
    {
        return new self(
            curl_command: array_key_exists('curl_command', $fields) ? $fields['curl_command'] : $this->curl_command,
            expires_at: array_key_exists('expires_at', $fields) ? $fields['expires_at'] : $this->expires_at,
            iri: array_key_exists('iri', $fields) ? $fields['iri'] : $this->iri,
            upload_method: array_key_exists('upload_method', $fields) ? $fields['upload_method'] : $this->upload_method,
            upload_url: array_key_exists('upload_url', $fields) ? $fields['upload_url'] : $this->upload_url,
            uuid: array_key_exists('uuid', $fields) ? $fields['uuid'] : $this->uuid,
        );
    }
}
