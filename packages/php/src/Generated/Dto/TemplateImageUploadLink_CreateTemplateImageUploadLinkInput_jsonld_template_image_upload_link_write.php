<?php

// AUTO-GENERATED FROM EASYMAILING OPENAPI. DO NOT EDIT BY HAND.
// Run `composer generate` to refresh.

declare(strict_types=1);

namespace Easymailing\Sdk\Generated\Dto;

final class TemplateImageUploadLink_CreateTemplateImageUploadLinkInput_jsonld_template_image_upload_link_write
{
    public function __construct(
        public readonly ?string $filename = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            filename: $data['filename'] ?? null,
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
            'filename' => $this->filename,
        ];
    }

    public function with(mixed ...$fields): self
    {
        return new self(
            filename: array_key_exists('filename', $fields) ? $fields['filename'] : $this->filename,
        );
    }
}
