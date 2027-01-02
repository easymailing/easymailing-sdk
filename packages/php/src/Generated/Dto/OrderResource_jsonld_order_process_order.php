<?php

// AUTO-GENERATED FROM EASYMAILING OPENAPI. DO NOT EDIT BY HAND.
// Run `composer generate` to refresh.

declare(strict_types=1);

namespace Easymailing\Sdk\Generated\Dto;

final class OrderResource_jsonld_order_process_order
{
    public function __construct(
        public readonly string $order_number,
        public readonly ?string $campaign_hash = null,
        public readonly ?string $expected_cart_revision = null,
        public readonly ?\DateTimeImmutable $processed_at = null,
        public readonly ?string $purchase_email = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            order_number: $data['order_number'],
            campaign_hash: $data['campaign_hash'] ?? null,
            expected_cart_revision: $data['expected_cart_revision'] ?? null,
            processed_at: isset($data['processed_at']) ? new \DateTimeImmutable($data['processed_at']) : null,
            purchase_email: $data['purchase_email'] ?? null,
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
            'order_number' => $this->order_number,
            'campaign_hash' => $this->campaign_hash,
            'expected_cart_revision' => $this->expected_cart_revision,
            'processed_at' => $this->processed_at?->format(\DateTimeInterface::ATOM),
            'purchase_email' => $this->purchase_email,
        ];
    }

    public function with(mixed ...$fields): self
    {
        return new self(
            order_number: array_key_exists('order_number', $fields) ? $fields['order_number'] : $this->order_number,
            campaign_hash: array_key_exists('campaign_hash', $fields) ? $fields['campaign_hash'] : $this->campaign_hash,
            expected_cart_revision: array_key_exists('expected_cart_revision', $fields) ? $fields['expected_cart_revision'] : $this->expected_cart_revision,
            processed_at: array_key_exists('processed_at', $fields) ? $fields['processed_at'] : $this->processed_at,
            purchase_email: array_key_exists('purchase_email', $fields) ? $fields['purchase_email'] : $this->purchase_email,
        );
    }
}
