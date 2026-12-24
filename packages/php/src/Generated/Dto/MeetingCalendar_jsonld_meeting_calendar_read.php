<?php

// AUTO-GENERATED FROM EASYMAILING OPENAPI. DO NOT EDIT BY HAND.
// Run `composer generate` to refresh.

declare(strict_types=1);

namespace Easymailing\Sdk\Generated\Dto;

final class MeetingCalendar_jsonld_meeting_calendar_read
{
    public function __construct(
        public readonly ?string $account_email = null,
        public readonly ?string $calendar_id = null,
        public readonly ?string $connection_uuid = null,
        public readonly ?string $iri = null,
        public readonly ?string $name = null,
        public readonly ?bool $owned = null,
        public readonly ?string $uuid = null,
        public readonly ?bool $writable = null,
        public readonly ?bool $can_remove_conference = null,
        public readonly ?bool $can_silence_notifications = null,
        public readonly ?\Easymailing\Sdk\Generated\Enum\MeetingConferenceType $native_conference = null,
        public readonly ?\Easymailing\Sdk\Generated\Enum\ConnectedAccountProvider $provider = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            account_email: $data['account_email'] ?? null,
            calendar_id: $data['calendar_id'] ?? null,
            connection_uuid: $data['connection_uuid'] ?? null,
            iri: $data['iri'] ?? null,
            name: $data['name'] ?? null,
            owned: $data['owned'] ?? null,
            uuid: $data['uuid'] ?? null,
            writable: $data['writable'] ?? null,
            can_remove_conference: $data['can_remove_conference'] ?? null,
            can_silence_notifications: $data['can_silence_notifications'] ?? null,
            native_conference: isset($data['native_conference']) ? \Easymailing\Sdk\Generated\Enum\MeetingConferenceType::from($data['native_conference']) : null,
            provider: isset($data['provider']) ? \Easymailing\Sdk\Generated\Enum\ConnectedAccountProvider::from($data['provider']) : null,
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
            'account_email' => $this->account_email,
            'calendar_id' => $this->calendar_id,
            'connection_uuid' => $this->connection_uuid,
            'iri' => $this->iri,
            'name' => $this->name,
            'owned' => $this->owned,
            'uuid' => $this->uuid,
            'writable' => $this->writable,
            'can_remove_conference' => $this->can_remove_conference,
            'can_silence_notifications' => $this->can_silence_notifications,
            'native_conference' => $this->native_conference?->value,
            'provider' => $this->provider?->value,
        ];
    }

    public function with(mixed ...$fields): self
    {
        return new self(
            account_email: array_key_exists('account_email', $fields) ? $fields['account_email'] : $this->account_email,
            calendar_id: array_key_exists('calendar_id', $fields) ? $fields['calendar_id'] : $this->calendar_id,
            connection_uuid: array_key_exists('connection_uuid', $fields) ? $fields['connection_uuid'] : $this->connection_uuid,
            iri: array_key_exists('iri', $fields) ? $fields['iri'] : $this->iri,
            name: array_key_exists('name', $fields) ? $fields['name'] : $this->name,
            owned: array_key_exists('owned', $fields) ? $fields['owned'] : $this->owned,
            uuid: array_key_exists('uuid', $fields) ? $fields['uuid'] : $this->uuid,
            writable: array_key_exists('writable', $fields) ? $fields['writable'] : $this->writable,
            can_remove_conference: array_key_exists('can_remove_conference', $fields) ? $fields['can_remove_conference'] : $this->can_remove_conference,
            can_silence_notifications: array_key_exists('can_silence_notifications', $fields) ? $fields['can_silence_notifications'] : $this->can_silence_notifications,
            native_conference: array_key_exists('native_conference', $fields) ? $fields['native_conference'] : $this->native_conference,
            provider: array_key_exists('provider', $fields) ? $fields['provider'] : $this->provider,
        );
    }
}
