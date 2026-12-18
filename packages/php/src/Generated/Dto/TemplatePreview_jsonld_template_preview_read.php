<?php

// AUTO-GENERATED FROM EASYMAILING OPENAPI. DO NOT EDIT BY HAND.
// Run `composer generate` to refresh.

declare(strict_types=1);

namespace Easymailing\Sdk\Generated\Dto;

final class TemplatePreview_jsonld_template_preview_read
{
    public function __construct(
        /** @var array<string,mixed>|null */
        public readonly ?array $checks = null,
        public readonly ?\Easymailing\Sdk\Generated\Enum\TemplatePreviewDevice $device = null,
        /** @var array<string,mixed>|null */
        public readonly ?array $image = null,
        public readonly ?string $iri = null,
        public readonly ?string $title = null,
        public readonly ?string $uuid = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            checks: $data['checks'] ?? null,
            device: isset($data['device']) ? \Easymailing\Sdk\Generated\Enum\TemplatePreviewDevice::from($data['device']) : null,
            image: $data['image'] ?? null,
            iri: $data['iri'] ?? null,
            title: $data['title'] ?? null,
            uuid: $data['uuid'] ?? null,
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
            'checks' => $this->checks,
            'device' => $this->device?->value,
            'image' => $this->image,
            'iri' => $this->iri,
            'title' => $this->title,
            'uuid' => $this->uuid,
        ];
    }

    public function with(mixed ...$fields): self
    {
        return new self(
            checks: array_key_exists('checks', $fields) ? $fields['checks'] : $this->checks,
            device: array_key_exists('device', $fields) ? $fields['device'] : $this->device,
            image: array_key_exists('image', $fields) ? $fields['image'] : $this->image,
            iri: array_key_exists('iri', $fields) ? $fields['iri'] : $this->iri,
            title: array_key_exists('title', $fields) ? $fields['title'] : $this->title,
            uuid: array_key_exists('uuid', $fields) ? $fields['uuid'] : $this->uuid,
        );
    }
}
