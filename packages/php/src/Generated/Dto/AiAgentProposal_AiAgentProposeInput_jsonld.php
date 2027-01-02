<?php

// AUTO-GENERATED FROM EASYMAILING OPENAPI. DO NOT EDIT BY HAND.
// Run `composer generate` to refresh.

declare(strict_types=1);

namespace Easymailing\Sdk\Generated\Dto;

final class AiAgentProposal_AiAgentProposeInput_jsonld
{
    public function __construct(
        public readonly string $description,
        public readonly ?\Easymailing\Sdk\Generated\Enum\AiAgentKind $kind,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            description: $data['description'],
            kind: isset($data['kind']) ? \Easymailing\Sdk\Generated\Enum\AiAgentKind::from($data['kind']) : null,
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
            'description' => $this->description,
            'kind' => $this->kind?->value,
        ];
    }

    public function with(mixed ...$fields): self
    {
        return new self(
            description: array_key_exists('description', $fields) ? $fields['description'] : $this->description,
            kind: array_key_exists('kind', $fields) ? $fields['kind'] : $this->kind,
        );
    }
}
