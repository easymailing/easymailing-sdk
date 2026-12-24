<?php

// AUTO-GENERATED FROM EASYMAILING OPENAPI. DO NOT EDIT BY HAND.
// Run `composer generate` to refresh.

declare(strict_types=1);

namespace Easymailing\Sdk\Generated\Dto;

final class ExternalForm_ExternalFormSampleInput_jsonld
{
    public function __construct(
        /** @var array<string,mixed> */
        public readonly array $answers,
        public readonly string $revision,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            answers: $data['answers'],
            revision: $data['revision'],
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
            'answers' => $this->answers,
            'revision' => $this->revision,
        ];
    }

    public function with(mixed ...$fields): self
    {
        return new self(
            answers: array_key_exists('answers', $fields) ? $fields['answers'] : $this->answers,
            revision: array_key_exists('revision', $fields) ? $fields['revision'] : $this->revision,
        );
    }
}
