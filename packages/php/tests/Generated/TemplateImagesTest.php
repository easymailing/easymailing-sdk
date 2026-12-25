<?php

declare(strict_types=1);

namespace Easymailing\Sdk\Tests\Generated;

use Easymailing\Sdk\Easymailing;
use Easymailing\Sdk\Exception\ServerException;
use Easymailing\Sdk\Telemetry\SdkEvent;
use Easymailing\Sdk\Tests\Helpers\MockTransport;
use PHPUnit\Framework\TestCase;

final class TemplateImagesTest extends TestCase
{
    private const BYTES = "\x89PNG\r\n\x1a\n\x00\xff";

    public function testUploadSendsBytesAndAnEncodedOptionalName(): void
    {
        $transport = new MockTransport();
        $client = new Easymailing(apiKey: 'key', baseUrl: 'https://api.test', transport: $transport);
        $transport->enqueue(201, ['url' => 'https://cdn.test/photo.png']);
        $image = $client->templateImages->create(self::BYTES, 'Día 1+.png');
        $request = $transport->received[0];
        self::assertSame('POST', $request->method);
        self::assertSame('https://api.test/template_images', $request->url);
        self::assertSame(self::BYTES, $request->body);
        self::assertSame('application/octet-stream', $request->headers['Content-Type']);
        self::assertSame('D%C3%ADa%201%2B.png', $request->headers['X-File-Name']);
        self::assertSame('key', $request->headers['X-Auth-Token']);
        self::assertSame('https://cdn.test/photo.png', $image->url);

        $transport->enqueue(201);
        $client->templateImages->create(self::BYTES);
        self::assertArrayNotHasKey('X-File-Name', $transport->received[1]->headers);
    }

    public function testSingleUseLinkNeedsOnlyBytesAndDoesNotExposeTheTokenInEvents(): void
    {
        $transport = new MockTransport();
        $events = [];
        $client = new Easymailing(
            accessToken: 'test-access', baseUrl: 'https://api.test', transport: $transport,
            onEvent: static function (SdkEvent $event) use (&$events): void { $events[] = $event; },
        );
        $token = str_repeat('a', 43);
        $transport->enqueue(201, ['url' => 'https://cdn.test/photo.png']);
        $client->templateImageUploads->update($token, self::BYTES);
        $request = $transport->received[0];
        self::assertSame('PUT', $request->method);
        self::assertSame('https://api.test/template_image_uploads/' . $token, $request->url);
        self::assertSame(self::BYTES, $request->body);
        self::assertSame('application/octet-stream', $request->headers['Content-Type']);
        self::assertSame('application/json', $request->headers['Accept']);
        self::assertArrayNotHasKey('Authorization', $request->headers);
        self::assertArrayNotHasKey('X-Auth-Token', $request->headers);
        self::assertCount(2, $events);
        self::assertStringNotContainsString($token, json_encode($events, JSON_THROW_ON_ERROR));
    }

    public function testLinkCreationAndImportStillSendJson(): void
    {
        $transport = new MockTransport();
        $client = new Easymailing(apiKey: 'key', transport: $transport);
        $transport->enqueue(201, ['upload_method' => 'PUT']);
        self::assertSame('PUT', $client->templateImageUploadLinks->create([])->upload_method);
        self::assertSame('{}', $transport->received[0]->body);
        $transport->enqueue(201);
        $body = ['url' => 'https://cdn.test/photo.png', 'filename' => null];
        $client->templateImages->import($body);
        self::assertSame($body, json_decode((string) $transport->received[1]->body, true, flags: JSON_THROW_ON_ERROR));
    }

    public function testSingleUseLinkIsNotReplayedAfterAnError(): void
    {
        $transport = new MockTransport();
        $events = [];
        $client = new Easymailing(
            apiKey: 'key', transport: $transport, maxRetries: 1,
            onEvent: static function (SdkEvent $event) use (&$events): void { $events[] = $event; },
        );
        $token = str_repeat('b', 43);
        $transport->enqueue(503, ['detail' => 'Expired link ' . $token]);
        $transport->enqueue(201);
        try {
            $client->templateImageUploads->update($token, self::BYTES);
            self::fail('Expected a server error');
        } catch (ServerException $error) {
            self::assertSame(503, $error->status);
        }
        self::assertCount(1, $transport->received);
        self::assertArrayNotHasKey('X-Auth-Token', $transport->received[0]->headers);
        self::assertCount(2, $events);
        self::assertStringNotContainsString($token, json_encode($events, JSON_THROW_ON_ERROR));
    }

    public function testInvalidUploadTokenIsRejectedBeforeSending(): void
    {
        $transport = new MockTransport();
        $client = new Easymailing(apiKey: 'key', transport: $transport, maxRetries: 0);
        $this->expectException(\InvalidArgumentException::class);
        $client->templateImageUploads->update('../other', self::BYTES);
    }
}
