<?php

// AUTO-GENERATED FROM EASYMAILING OPENAPI. DO NOT EDIT BY HAND.
// Run `composer generate` to refresh.

declare(strict_types=1);

namespace Easymailing\Sdk\Generated\Dto;

final class TemplateImage_ImportTemplateImageInput_jsonld_template_image_import
{
    public function __construct(
        public readonly string $url,
        public readonly ?string $filename = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            url: $data['url'],
            filename: $data['filename'] ?? null,
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
            'url' => $this->url,
            'filename' => $this->filename,
        ];
    }

    public function with(mixed ...$fields): self
    {
        return new self(
            url: array_key_exists('url', $fields) ? $fields['url'] : $this->url,
            filename: array_key_exists('filename', $fields) ? $fields['filename'] : $this->filename,
        );
    }
}
