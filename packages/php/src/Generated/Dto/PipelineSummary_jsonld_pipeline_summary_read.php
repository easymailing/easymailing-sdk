<?php

// AUTO-GENERATED FROM EASYMAILING OPENAPI. DO NOT EDIT BY HAND.
// Run `composer generate` to refresh.

declare(strict_types=1);

namespace Easymailing\Sdk\Generated\Dto;

final class PipelineSummary_jsonld_pipeline_summary_read
{
    public function __construct(
        public readonly ?\DateTimeImmutable $calculated_at = null,
        /** @var list<array<string,mixed>>|null */
        public readonly ?array $close_months = null,
        public readonly ?string $iri = null,
        public readonly ?string $name = null,
        /** @var array<string,mixed>|null */
        public readonly ?array $open_totals = null,
        public readonly ?string $reference_currency = null,
        /** @var list<array<string,mixed>>|null */
        public readonly ?array $stages = null,
        /** @var array<string,mixed>|null */
        public readonly ?array $totals = null,
        public readonly ?string $uuid = null,
        /** @var array<string,mixed>|null */
        public readonly ?array $without_close_date = null,
        /** @var array<string,mixed>|null */
        public readonly ?array $without_stage = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            calculated_at: isset($data['calculated_at']) ? new \DateTimeImmutable($data['calculated_at']) : null,
            close_months: $data['close_months'] ?? null,
            iri: $data['iri'] ?? null,
            name: $data['name'] ?? null,
            open_totals: $data['open_totals'] ?? null,
            reference_currency: $data['reference_currency'] ?? null,
            stages: $data['stages'] ?? null,
            totals: $data['totals'] ?? null,
            uuid: $data['uuid'] ?? null,
            without_close_date: $data['without_close_date'] ?? null,
            without_stage: $data['without_stage'] ?? null,
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
            'calculated_at' => $this->calculated_at?->format(\DateTimeInterface::ATOM),
            'close_months' => $this->close_months,
            'iri' => $this->iri,
            'name' => $this->name,
            'open_totals' => $this->open_totals,
            'reference_currency' => $this->reference_currency,
            'stages' => $this->stages,
            'totals' => $this->totals,
            'uuid' => $this->uuid,
            'without_close_date' => $this->without_close_date,
            'without_stage' => $this->without_stage,
        ];
    }

    public function with(mixed ...$fields): self
    {
        return new self(
            calculated_at: array_key_exists('calculated_at', $fields) ? $fields['calculated_at'] : $this->calculated_at,
            close_months: array_key_exists('close_months', $fields) ? $fields['close_months'] : $this->close_months,
            iri: array_key_exists('iri', $fields) ? $fields['iri'] : $this->iri,
            name: array_key_exists('name', $fields) ? $fields['name'] : $this->name,
            open_totals: array_key_exists('open_totals', $fields) ? $fields['open_totals'] : $this->open_totals,
            reference_currency: array_key_exists('reference_currency', $fields) ? $fields['reference_currency'] : $this->reference_currency,
            stages: array_key_exists('stages', $fields) ? $fields['stages'] : $this->stages,
            totals: array_key_exists('totals', $fields) ? $fields['totals'] : $this->totals,
            uuid: array_key_exists('uuid', $fields) ? $fields['uuid'] : $this->uuid,
            without_close_date: array_key_exists('without_close_date', $fields) ? $fields['without_close_date'] : $this->without_close_date,
            without_stage: array_key_exists('without_stage', $fields) ? $fields['without_stage'] : $this->without_stage,
        );
    }
}
