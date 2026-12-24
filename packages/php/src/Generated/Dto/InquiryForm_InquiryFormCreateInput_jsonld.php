<?php

// AUTO-GENERATED FROM EASYMAILING OPENAPI. DO NOT EDIT BY HAND.
// Run `composer generate` to refresh.

declare(strict_types=1);

namespace Easymailing\Sdk\Generated\Dto;

final class InquiryForm_InquiryFormCreateInput_jsonld
{
    public function __construct(
        public readonly string $title,
        public readonly \Easymailing\Sdk\Generated\Enum\SuscriptionFormType $type,
        public readonly ?string $locale = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            title: $data['title'],
            type: \Easymailing\Sdk\Generated\Enum\SuscriptionFormType::from($data['type']),
            locale: $data['locale'] ?? null,
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
            'title' => $this->title,
            'type' => $this->type->value,
            'locale' => $this->locale,
        ];
    }

    public function with(mixed ...$fields): self
    {
        return new self(
            title: array_key_exists('title', $fields) ? $fields['title'] : $this->title,
            type: array_key_exists('type', $fields) ? $fields['type'] : $this->type,
            locale: array_key_exists('locale', $fields) ? $fields['locale'] : $this->locale,
        );
    }
}
