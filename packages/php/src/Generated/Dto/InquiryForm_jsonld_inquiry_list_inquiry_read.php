<?php

// AUTO-GENERATED FROM EASYMAILING OPENAPI. DO NOT EDIT BY HAND.
// Run `composer generate` to refresh.

declare(strict_types=1);

namespace Easymailing\Sdk\Generated\Dto;

final class InquiryForm_jsonld_inquiry_list_inquiry_read
{
    public function __construct(
        public readonly ?\DateTimeImmutable $created_at = null,
        /** @var array<string,mixed>|null */
        public readonly ?array $crm_data_policy = null,
        public readonly ?\Easymailing\Sdk\Generated\Enum\InquiryFormCrmAvailability $inquiry_crm_availability = null,
        /** @var array<string,mixed>|null */
        public readonly ?array $installation = null,
        public readonly ?string $iri = null,
        public readonly ?string $locale = null,
        public readonly ?bool $pending_changes = null,
        /** @var array<string,mixed>|null */
        public readonly ?array $popup_behavior = null,
        public readonly ?string $purpose = null,
        public readonly ?string $share_url = null,
        public readonly ?\Easymailing\Sdk\Generated\Enum\SuscriptionFormStatus $status = null,
        public readonly ?string $title = null,
        public readonly ?\Easymailing\Sdk\Generated\Enum\SuscriptionFormType $type = null,
        public readonly ?\DateTimeImmutable $updated_at = null,
        public readonly ?string $uuid = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            created_at: isset($data['created_at']) ? new \DateTimeImmutable($data['created_at']) : null,
            crm_data_policy: $data['crm_data_policy'] ?? null,
            inquiry_crm_availability: isset($data['inquiry_crm_availability']) ? \Easymailing\Sdk\Generated\Enum\InquiryFormCrmAvailability::from($data['inquiry_crm_availability']) : null,
            installation: $data['installation'] ?? null,
            iri: $data['iri'] ?? null,
            locale: $data['locale'] ?? null,
            pending_changes: $data['pending_changes'] ?? null,
            popup_behavior: $data['popup_behavior'] ?? null,
            purpose: $data['purpose'] ?? null,
            share_url: $data['share_url'] ?? null,
            status: isset($data['status']) ? \Easymailing\Sdk\Generated\Enum\SuscriptionFormStatus::from($data['status']) : null,
            title: $data['title'] ?? null,
            type: isset($data['type']) ? \Easymailing\Sdk\Generated\Enum\SuscriptionFormType::from($data['type']) : null,
            updated_at: isset($data['updated_at']) ? new \DateTimeImmutable($data['updated_at']) : null,
            uuid: $data['uuid'] ?? null,
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
            'created_at' => $this->created_at?->format(\DateTimeInterface::ATOM),
            'crm_data_policy' => $this->crm_data_policy,
            'inquiry_crm_availability' => $this->inquiry_crm_availability?->value,
            'installation' => $this->installation,
            'iri' => $this->iri,
            'locale' => $this->locale,
            'pending_changes' => $this->pending_changes,
            'popup_behavior' => $this->popup_behavior,
            'purpose' => $this->purpose,
            'share_url' => $this->share_url,
            'status' => $this->status?->value,
            'title' => $this->title,
            'type' => $this->type?->value,
            'updated_at' => $this->updated_at?->format(\DateTimeInterface::ATOM),
            'uuid' => $this->uuid,
        ];
    }

    public function with(mixed ...$fields): self
    {
        return new self(
            created_at: array_key_exists('created_at', $fields) ? $fields['created_at'] : $this->created_at,
            crm_data_policy: array_key_exists('crm_data_policy', $fields) ? $fields['crm_data_policy'] : $this->crm_data_policy,
            inquiry_crm_availability: array_key_exists('inquiry_crm_availability', $fields) ? $fields['inquiry_crm_availability'] : $this->inquiry_crm_availability,
            installation: array_key_exists('installation', $fields) ? $fields['installation'] : $this->installation,
            iri: array_key_exists('iri', $fields) ? $fields['iri'] : $this->iri,
            locale: array_key_exists('locale', $fields) ? $fields['locale'] : $this->locale,
            pending_changes: array_key_exists('pending_changes', $fields) ? $fields['pending_changes'] : $this->pending_changes,
            popup_behavior: array_key_exists('popup_behavior', $fields) ? $fields['popup_behavior'] : $this->popup_behavior,
            purpose: array_key_exists('purpose', $fields) ? $fields['purpose'] : $this->purpose,
            share_url: array_key_exists('share_url', $fields) ? $fields['share_url'] : $this->share_url,
            status: array_key_exists('status', $fields) ? $fields['status'] : $this->status,
            title: array_key_exists('title', $fields) ? $fields['title'] : $this->title,
            type: array_key_exists('type', $fields) ? $fields['type'] : $this->type,
            updated_at: array_key_exists('updated_at', $fields) ? $fields['updated_at'] : $this->updated_at,
            uuid: array_key_exists('uuid', $fields) ? $fields['uuid'] : $this->uuid,
        );
    }
}
