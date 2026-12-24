<?php

declare(strict_types=1);

namespace Easymailing\Sdk\Tests\Webhooks;

use Easymailing\Sdk\Exception\MalformedWebhookException;
use Easymailing\Sdk\Generated\Webhooks\WebhookEvents;
use Easymailing\Sdk\Webhooks\EventParser;
use Easymailing\Sdk\Webhooks\WebhooksClient;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class DeliveryTest extends TestCase
{
    private const ITEM = [
        'id' => '/webhooks/w/webhook_events/1',
        'date' => '2026-12-01T10:00:00Z',
        'event_type' => 'crm_opportunity_created',
        'event_data' => ['record' => ['primary_contact_id' => null]],
    ];

    public function testAllEventsArePreservedAndEventDataIsAlsoExposedAsData(): void
    {
        $other = ['event_type' => 'future', 'event_data' => ['active' => false]];
        $events = (new WebhooksClient())->parseBatch(json_encode([self::ITEM, $other], JSON_THROW_ON_ERROR));
        self::assertSame(self::ITEM + ['data' => self::ITEM['event_data']], $events[0]);
        self::assertSame($other + ['data' => $other['event_data']], $events[1]);
        self::assertSame($events[0], EventParser::parse(json_encode(self::ITEM, JSON_THROW_ON_ERROR)));
        self::assertCount(100, EventParser::parseBatch(json_encode(array_fill(0, 100, self::ITEM), JSON_THROW_ON_ERROR)));
    }

    /** @return iterable<string, array{string}> */
    public static function malformedBatches(): iterable
    {
        yield 'invalid JSON' => ['{'];
        yield 'empty' => ['[]'];
        yield 'object' => ['{"0":{"event_type":"a","event_data":{}}}'];
        yield 'invalid second item' => [json_encode([self::ITEM, ['event_type' => 'invalid']], JSON_THROW_ON_ERROR)];
        yield 'too many items' => [json_encode(array_fill(0, 101, self::ITEM), JSON_THROW_ON_ERROR)];
    }

    #[DataProvider('malformedBatches')]
    public function testMalformedBatchesAreRejectedInFull(string $payload): void
    {
        $this->expectException(MalformedWebhookException::class);
        EventParser::parseBatch($payload);
    }

    public function testKnownTypesIncludeTheCrmAndChannelEvents(): void
    {
        self::assertContains('crm_opportunity_created', WebhookEvents::all());
        self::assertContains('member_whatsapp_subscribed', WebhookEvents::all());
    }
}
