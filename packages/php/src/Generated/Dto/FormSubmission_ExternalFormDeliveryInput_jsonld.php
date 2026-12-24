<?php

// AUTO-GENERATED FROM EASYMAILING OPENAPI. DO NOT EDIT BY HAND.
// Run `composer generate` to refresh.

declare(strict_types=1);

namespace Easymailing\Sdk\Generated\Dto;

final class FormSubmission_ExternalFormDeliveryInput_jsonld
{
    public function __construct(
        /** @var array<string,mixed> */
        public readonly array $answers,
        public readonly string $external_id,
        public readonly string $form,
        public readonly ?string $form_revision = null,
        public readonly ?\DateTimeImmutable $submitted_at = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            answers: $data['answers'],
            external_id: $data['external_id'],
            form: $data['form'],
            form_revision: $data['form_revision'] ?? null,
            submitted_at: isset($data['submitted_at']) ? new \DateTimeImmutable($data['submitted_at']) : null,
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
            'answers' => $this->answers,
            'external_id' => $this->external_id,
            'form' => $this->form,
            'form_revision' => $this->form_revision,
            'submitted_at' => $this->submitted_at?->format(\DateTimeInterface::ATOM),
        ];
    }

    public function with(mixed ...$fields): self
    {
        return new self(
            answers: array_key_exists('answers', $fields) ? $fields['answers'] : $this->answers,
            external_id: array_key_exists('external_id', $fields) ? $fields['external_id'] : $this->external_id,
            form: array_key_exists('form', $fields) ? $fields['form'] : $this->form,
            form_revision: array_key_exists('form_revision', $fields) ? $fields['form_revision'] : $this->form_revision,
            submitted_at: array_key_exists('submitted_at', $fields) ? $fields['submitted_at'] : $this->submitted_at,
        );
    }
}
