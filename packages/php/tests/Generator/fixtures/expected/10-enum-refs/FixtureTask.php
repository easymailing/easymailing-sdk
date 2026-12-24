<?php

// AUTO-GENERATED FROM EASYMAILING OPENAPI. DO NOT EDIT BY HAND.
// Run `composer generate` to refresh.

declare(strict_types=1);

namespace Easymailing\Sdk\Generated\Dto;

final class FixtureTask
{
    public function __construct(
        public readonly string $uuid,
        public readonly \Easymailing\Sdk\Generated\Enum\FixtureStatus $status,
        public readonly ?\Easymailing\Sdk\Generated\Enum\FixturePriority $priority = null,
        /** @var list<\Easymailing\Sdk\Generated\Enum\FixtureStatus>|null */
        public readonly ?array $history = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            uuid: $data['uuid'],
            status: \Easymailing\Sdk\Generated\Enum\FixtureStatus::from($data['status']),
            priority: isset($data['priority']) ? \Easymailing\Sdk\Generated\Enum\FixturePriority::from($data['priority']) : null,
            history: isset($data['history']) ? array_map(fn($x) => \Easymailing\Sdk\Generated\Enum\FixtureStatus::from($x), $data['history']) : null,
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
            'uuid' => $this->uuid,
            'status' => $this->status->value,
            'priority' => $this->priority?->value,
            'history' => $this->history !== null ? array_map(fn($x) => $x->value, $this->history) : null,
        ];
    }

    public function with(mixed ...$fields): self
    {
        return new self(
            uuid: array_key_exists('uuid', $fields) ? $fields['uuid'] : $this->uuid,
            status: array_key_exists('status', $fields) ? $fields['status'] : $this->status,
            priority: array_key_exists('priority', $fields) ? $fields['priority'] : $this->priority,
            history: array_key_exists('history', $fields) ? $fields['history'] : $this->history,
        );
    }
}
