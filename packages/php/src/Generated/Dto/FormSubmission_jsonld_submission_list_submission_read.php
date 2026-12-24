<?php

// AUTO-GENERATED FROM EASYMAILING OPENAPI. DO NOT EDIT BY HAND.
// Run `composer generate` to refresh.

declare(strict_types=1);

namespace Easymailing\Sdk\Generated\Dto;

final class FormSubmission_jsonld_submission_list_submission_read
{
    public function __construct(
        /** @var list<array<string,mixed>>|null */
        public readonly ?array $answers = null,
        public readonly ?\Easymailing\Sdk\Generated\Enum\PublicFormConfirmationStatus $confirmation_status = null,
        public readonly ?string $contact = null,
        public readonly ?string $contact_outcome = null,
        /** @var array<string,mixed>|null */
        public readonly ?array $contact_review = null,
        public readonly ?\Easymailing\Sdk\Generated\Enum\FormSubmissionContactState $contact_state = null,
        public readonly ?string $display_name = null,
        public readonly ?string $email = null,
        public readonly ?\Easymailing\Sdk\Generated\Enum\PublicFormChannelSubscriptionStatus $email_status = null,
        public readonly ?string $external_id = null,
        public readonly ?string $form = null,
        public readonly ?string $form_title = null,
        public readonly ?string $iri = null,
        public readonly ?bool $new_contact = null,
        public readonly ?string $phone = null,
        public readonly ?\Easymailing\Sdk\Generated\Enum\SuscriptionFormPurpose $purpose = null,
        public readonly ?\Easymailing\Sdk\Generated\Enum\PublicFormChannelSubscriptionStatus $sms_status = null,
        public readonly ?string $source = null,
        public readonly ?\DateTimeImmutable $source_submitted_at = null,
        public readonly ?\DateTimeImmutable $submitted_at = null,
        public readonly ?string $uuid = null,
        public readonly ?\Easymailing\Sdk\Generated\Enum\PublicFormChannelSubscriptionStatus $whatsapp_status = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            answers: $data['answers'] ?? null,
            confirmation_status: isset($data['confirmation_status']) ? \Easymailing\Sdk\Generated\Enum\PublicFormConfirmationStatus::from($data['confirmation_status']) : null,
            contact: $data['contact'] ?? null,
            contact_outcome: $data['contact_outcome'] ?? null,
            contact_review: $data['contact_review'] ?? null,
            contact_state: isset($data['contact_state']) ? \Easymailing\Sdk\Generated\Enum\FormSubmissionContactState::from($data['contact_state']) : null,
            display_name: $data['display_name'] ?? null,
            email: $data['email'] ?? null,
            email_status: isset($data['email_status']) ? \Easymailing\Sdk\Generated\Enum\PublicFormChannelSubscriptionStatus::from($data['email_status']) : null,
            external_id: $data['external_id'] ?? null,
            form: $data['form'] ?? null,
            form_title: $data['form_title'] ?? null,
            iri: $data['iri'] ?? null,
            new_contact: $data['new_contact'] ?? null,
            phone: $data['phone'] ?? null,
            purpose: isset($data['purpose']) ? \Easymailing\Sdk\Generated\Enum\SuscriptionFormPurpose::from($data['purpose']) : null,
            sms_status: isset($data['sms_status']) ? \Easymailing\Sdk\Generated\Enum\PublicFormChannelSubscriptionStatus::from($data['sms_status']) : null,
            source: $data['source'] ?? null,
            source_submitted_at: isset($data['source_submitted_at']) ? new \DateTimeImmutable($data['source_submitted_at']) : null,
            submitted_at: isset($data['submitted_at']) ? new \DateTimeImmutable($data['submitted_at']) : null,
            uuid: $data['uuid'] ?? null,
            whatsapp_status: isset($data['whatsapp_status']) ? \Easymailing\Sdk\Generated\Enum\PublicFormChannelSubscriptionStatus::from($data['whatsapp_status']) : null,
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
            'answers' => $this->answers,
            'confirmation_status' => $this->confirmation_status?->value,
            'contact' => $this->contact,
            'contact_outcome' => $this->contact_outcome,
            'contact_review' => $this->contact_review,
            'contact_state' => $this->contact_state?->value,
            'display_name' => $this->display_name,
            'email' => $this->email,
            'email_status' => $this->email_status?->value,
            'external_id' => $this->external_id,
            'form' => $this->form,
            'form_title' => $this->form_title,
            'iri' => $this->iri,
            'new_contact' => $this->new_contact,
            'phone' => $this->phone,
            'purpose' => $this->purpose?->value,
            'sms_status' => $this->sms_status?->value,
            'source' => $this->source,
            'source_submitted_at' => $this->source_submitted_at?->format(\DateTimeInterface::ATOM),
            'submitted_at' => $this->submitted_at?->format(\DateTimeInterface::ATOM),
            'uuid' => $this->uuid,
            'whatsapp_status' => $this->whatsapp_status?->value,
        ];
    }

    public function with(mixed ...$fields): self
    {
        return new self(
            answers: array_key_exists('answers', $fields) ? $fields['answers'] : $this->answers,
            confirmation_status: array_key_exists('confirmation_status', $fields) ? $fields['confirmation_status'] : $this->confirmation_status,
            contact: array_key_exists('contact', $fields) ? $fields['contact'] : $this->contact,
            contact_outcome: array_key_exists('contact_outcome', $fields) ? $fields['contact_outcome'] : $this->contact_outcome,
            contact_review: array_key_exists('contact_review', $fields) ? $fields['contact_review'] : $this->contact_review,
            contact_state: array_key_exists('contact_state', $fields) ? $fields['contact_state'] : $this->contact_state,
            display_name: array_key_exists('display_name', $fields) ? $fields['display_name'] : $this->display_name,
            email: array_key_exists('email', $fields) ? $fields['email'] : $this->email,
            email_status: array_key_exists('email_status', $fields) ? $fields['email_status'] : $this->email_status,
            external_id: array_key_exists('external_id', $fields) ? $fields['external_id'] : $this->external_id,
            form: array_key_exists('form', $fields) ? $fields['form'] : $this->form,
            form_title: array_key_exists('form_title', $fields) ? $fields['form_title'] : $this->form_title,
            iri: array_key_exists('iri', $fields) ? $fields['iri'] : $this->iri,
            new_contact: array_key_exists('new_contact', $fields) ? $fields['new_contact'] : $this->new_contact,
            phone: array_key_exists('phone', $fields) ? $fields['phone'] : $this->phone,
            purpose: array_key_exists('purpose', $fields) ? $fields['purpose'] : $this->purpose,
            sms_status: array_key_exists('sms_status', $fields) ? $fields['sms_status'] : $this->sms_status,
            source: array_key_exists('source', $fields) ? $fields['source'] : $this->source,
            source_submitted_at: array_key_exists('source_submitted_at', $fields) ? $fields['source_submitted_at'] : $this->source_submitted_at,
            submitted_at: array_key_exists('submitted_at', $fields) ? $fields['submitted_at'] : $this->submitted_at,
            uuid: array_key_exists('uuid', $fields) ? $fields['uuid'] : $this->uuid,
            whatsapp_status: array_key_exists('whatsapp_status', $fields) ? $fields['whatsapp_status'] : $this->whatsapp_status,
        );
    }
}
