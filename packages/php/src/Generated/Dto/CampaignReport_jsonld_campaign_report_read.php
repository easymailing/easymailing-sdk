<?php

// AUTO-GENERATED FROM EASYMAILING OPENAPI. DO NOT EDIT BY HAND.
// Run `composer generate` to refresh.

declare(strict_types=1);

namespace Easymailing\Sdk\Generated\Dto;

final class CampaignReport_jsonld_campaign_report_read
{
    public function __construct(
        /** @var array<string,mixed>|null */
        public readonly ?array $benchmark = null,
        public readonly ?\DateTimeImmutable $calculated_at = null,
        public readonly ?\DateTimeImmutable $finished_at = null,
        /** @var list<array<string,mixed>>|null */
        public readonly ?array $first_24_hours = null,
        public readonly ?string $iri = null,
        /** @var list<array<string,mixed>>|null */
        public readonly ?array $opens_by_country = null,
        /** @var list<array<string,mixed>>|null */
        public readonly ?array $opens_by_device = null,
        /** @var list<array<string,mixed>>|null */
        public readonly ?array $opens_by_email_client = null,
        /** @var array<string,mixed>|null */
        public readonly ?array $performance = null,
        public readonly ?int $recipients = null,
        /** @var array<string,mixed>|null */
        public readonly ?array $score = null,
        public readonly ?\DateTimeImmutable $sent_at = null,
        public readonly ?string $title = null,
        /** @var list<array<string,mixed>>|null */
        public readonly ?array $top_links = null,
        public readonly ?string $type = null,
        public readonly ?string $uuid = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            benchmark: $data['benchmark'] ?? null,
            calculated_at: isset($data['calculated_at']) ? new \DateTimeImmutable($data['calculated_at']) : null,
            finished_at: isset($data['finished_at']) ? new \DateTimeImmutable($data['finished_at']) : null,
            first_24_hours: $data['first_24_hours'] ?? null,
            iri: $data['iri'] ?? null,
            opens_by_country: $data['opens_by_country'] ?? null,
            opens_by_device: $data['opens_by_device'] ?? null,
            opens_by_email_client: $data['opens_by_email_client'] ?? null,
            performance: $data['performance'] ?? null,
            recipients: $data['recipients'] ?? null,
            score: $data['score'] ?? null,
            sent_at: isset($data['sent_at']) ? new \DateTimeImmutable($data['sent_at']) : null,
            title: $data['title'] ?? null,
            top_links: $data['top_links'] ?? null,
            type: $data['type'] ?? null,
            uuid: $data['uuid'] ?? null,
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
            'benchmark' => $this->benchmark,
            'calculated_at' => $this->calculated_at?->format(\DateTimeInterface::ATOM),
            'finished_at' => $this->finished_at?->format(\DateTimeInterface::ATOM),
            'first_24_hours' => $this->first_24_hours,
            'iri' => $this->iri,
            'opens_by_country' => $this->opens_by_country,
            'opens_by_device' => $this->opens_by_device,
            'opens_by_email_client' => $this->opens_by_email_client,
            'performance' => $this->performance,
            'recipients' => $this->recipients,
            'score' => $this->score,
            'sent_at' => $this->sent_at?->format(\DateTimeInterface::ATOM),
            'title' => $this->title,
            'top_links' => $this->top_links,
            'type' => $this->type,
            'uuid' => $this->uuid,
        ];
    }

    public function with(mixed ...$fields): self
    {
        return new self(
            benchmark: array_key_exists('benchmark', $fields) ? $fields['benchmark'] : $this->benchmark,
            calculated_at: array_key_exists('calculated_at', $fields) ? $fields['calculated_at'] : $this->calculated_at,
            finished_at: array_key_exists('finished_at', $fields) ? $fields['finished_at'] : $this->finished_at,
            first_24_hours: array_key_exists('first_24_hours', $fields) ? $fields['first_24_hours'] : $this->first_24_hours,
            iri: array_key_exists('iri', $fields) ? $fields['iri'] : $this->iri,
            opens_by_country: array_key_exists('opens_by_country', $fields) ? $fields['opens_by_country'] : $this->opens_by_country,
            opens_by_device: array_key_exists('opens_by_device', $fields) ? $fields['opens_by_device'] : $this->opens_by_device,
            opens_by_email_client: array_key_exists('opens_by_email_client', $fields) ? $fields['opens_by_email_client'] : $this->opens_by_email_client,
            performance: array_key_exists('performance', $fields) ? $fields['performance'] : $this->performance,
            recipients: array_key_exists('recipients', $fields) ? $fields['recipients'] : $this->recipients,
            score: array_key_exists('score', $fields) ? $fields['score'] : $this->score,
            sent_at: array_key_exists('sent_at', $fields) ? $fields['sent_at'] : $this->sent_at,
            title: array_key_exists('title', $fields) ? $fields['title'] : $this->title,
            top_links: array_key_exists('top_links', $fields) ? $fields['top_links'] : $this->top_links,
            type: array_key_exists('type', $fields) ? $fields['type'] : $this->type,
            uuid: array_key_exists('uuid', $fields) ? $fields['uuid'] : $this->uuid,
        );
    }
}
