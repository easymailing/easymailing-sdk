<?php

declare(strict_types=1);

namespace Easymailing\Sdk\Webhooks;

use Easymailing\Sdk\Exception\MalformedWebhookException;
use JsonException;

/**
 * Parses webhook payload JSON.
 *
 * Distinct from signature verification — callers should ALWAYS call
 * `verify()` first; this function trusts the input.
 */
final class EventParser
{
    /**
     * @return array{event_type: string, webhook_id?: string, data: mixed}
     * @throws MalformedWebhookException on invalid JSON, non-object root, or
     *         missing event type or data
     *
     * @see \Easymailing\Sdk\Generated\Webhooks\WebhookEvents for the catalogue
     *      of known event_type constants (regenerated from the upstream
     *      WebhookEventType PHP enum via `composer generate:webhooks`).
     */
    public static function parse(string $payload): array
    {
        return self::readEvent(self::decode($payload), $payload);
    }

    /** @return list<array{event_type: string, webhook_id?: string, data: mixed}> */
    public static function parseBatch(string $payload): array
    {
        $items = self::decode($payload);
        // json_decode(..., true) also maps objects with numeric keys to lists.
        if (!str_starts_with(ltrim($payload), '[') || !is_array($items) || $items === [] || count($items) > 100) {
            throw new MalformedWebhookException('Expected a batch of 1 to 100 webhook events', $payload);
        }
        $events = [];
        foreach ($items as $item) {
            $events[] = self::readEvent($item, $payload);
        }
        return $events;
    }

    private static function decode(string $payload): mixed
    {
        try {
            return json_decode($payload, true, flags: JSON_THROW_ON_ERROR);
        } catch (JsonException $e) {
            throw new MalformedWebhookException(
                'Webhook payload is not valid JSON: ' . $e->getMessage(),
                $payload,
                $e,
            );
        }
    }

    /** @return array{event_type: string, webhook_id?: string, data: mixed} */
    private static function readEvent(mixed $parsed, string $payload): array
    {
        if (!is_array($parsed)) {
            throw new MalformedWebhookException(
                'Webhook payload must be a JSON object',
                $payload,
            );
        }
        if (!is_string($parsed['event_type'] ?? null)) {
            throw new MalformedWebhookException(
                'Webhook payload is missing event_type',
                $payload,
            );
        }
        if (!array_key_exists('data', $parsed)) {
            if (!array_key_exists('event_data', $parsed)) {
                throw new MalformedWebhookException('Webhook payload is missing data or event_data', $payload);
            }
            $parsed['data'] = $parsed['event_data'];
        }
        /** @var array{event_type: string, webhook_id?: string, data: mixed} $parsed */
        return $parsed;
    }
}
