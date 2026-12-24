<?php

declare(strict_types=1);

namespace Easymailing\Sdk\Tests\Generated;

use Easymailing\Sdk\Easymailing;
use Easymailing\Sdk\Generated\Dto\ExternalForm_ExternalFormSampleInput;
use Easymailing\Sdk\Generated\Dto\FormSubmission_ExternalFormDeliveryInput;
use Easymailing\Sdk\Generated\Dto\InquiryForm_InquiryFormDuplicateInput;
use Easymailing\Sdk\Generated\Dto\InquiryForm_InquiryFormUpdateInput;
use Easymailing\Sdk\Generated\Enum\ExternalFormAttributeType;
use Easymailing\Sdk\Generated\Enum\ExternalFormTarget;
use Easymailing\Sdk\Tests\Helpers\MockTransport;
use PHPUnit\Framework\TestCase;

final class FormsTest extends TestCase
{
    private MockTransport $transport;
    private Easymailing $client;

    protected function setUp(): void
    {
        $this->transport = new MockTransport();
        $this->client = new Easymailing(apiKey: 'test-key', baseUrl: 'https://api.test', transport: $this->transport);
    }

    public function testWebsiteFieldTypesIncludeOptionsAndRecordOnlyLists(): void
    {
        self::assertSame('enum', ExternalFormAttributeType::Enum->value);
        self::assertSame('multi_enum', ExternalFormAttributeType::MultiEnum->value);
        self::assertSame('money', ExternalFormAttributeType::Money->value);
        self::assertSame('list', ExternalFormTarget::List->value);
    }

    public function testWebsiteDeliveryOmitsUnsetFieldsButPreservesTypedValues(): void
    {
        $this->transport->enqueue(201, ['status' => 'received', 'received_at' => '2026-12-01T10:00:00Z']);
        $answers = ['email' => 'a@example.test', 'guests' => 0, 'opt_in' => false, 'cost' => 1.5, 'postal_code' => '0123', 'start' => '2028-02-29', 'topics' => ['CRM', 'SEO']];
        $receipt = $this->client->formSubmissions->create(new FormSubmission_ExternalFormDeliveryInput(
            answers: $answers,
            external_id: 'submission-1',
            form: '/external_forms/site',
        ));
        $request = $this->transport->received[0];
        self::assertSame('POST', $request->method);
        self::assertSame('https://api.test/form_submissions', $request->url);
        self::assertSame('test-key', $request->headers['X-Auth-Token']);
        self::assertArrayNotHasKey('Authorization', $request->headers);
        self::assertSame([
            'answers' => $answers,
            'external_id' => 'submission-1',
            'form' => '/external_forms/site',
        ], json_decode((string) $request->body, true, flags: JSON_THROW_ON_ERROR));
        self::assertSame('received', $receipt->status);
        self::assertSame('2026-12-01', $receipt->received_at?->format('Y-m-d'));
    }

    public function testAFormUpdateOnlySendsChangedSettingsAndAnUntitledCopyUsesAnObject(): void
    {
        $this->transport->enqueue(200, ['title' => 'Renamed']);
        $this->client->inquiryForms->update('form', new InquiryForm_InquiryFormUpdateInput(title: 'Renamed'));
        self::assertJsonStringEqualsJsonString('{"title":"Renamed"}', (string) $this->transport->received[0]->body);
        $this->transport->enqueue(201, ['title' => 'Copy']);
        $this->client->inquiryForms->duplicate('form', new InquiryForm_InquiryFormDuplicateInput());
        self::assertSame('{}', $this->transport->received[1]->body);
    }

    public function testDeliveryKeyIsReturnedByActivationAndNeverReplacesTheAccountKey(): void
    {
        $this->transport->enqueue(200, ['delivery_key' => 'example-delivery-key']);
        $result = $this->client->externalForms->activate('site', new ExternalForm_ExternalFormSampleInput(
            answers: ['email' => 'a@example.test'], revision: str_repeat('a', 64),
        ));
        self::assertSame('example-delivery-key', $result->delivery_key);
        self::assertSame('https://api.test/external_forms/site/actions/activate', $this->transport->received[0]->url);
        $this->transport->enqueue(200, ['external_id' => null, 'source_submitted_at' => null]);
        $row = $this->client->formSubmissions->get('inquiry');
        self::assertNull($row->external_id);
        self::assertNull($row->source_submitted_at);
        self::assertSame('test-key', $this->transport->received[1]->headers['X-Auth-Token']);
    }

    public function testOAuthReviewUsesTheOriginalCursorAndSubmissionRevision(): void
    {
        $client = new Easymailing(accessToken: 'test-access', baseUrl: 'https://api.test', transport: $this->transport);
        $this->transport->enqueue(200, ['hydra:member' => [['new_contact' => false]], 'hydra:view' => ['hydra:next' => '/form_submissions?cursor%5Bgt%5D=next']]);
        $page = $client->formSubmissions->list(['cursor[gt]' => 'v1.plus+/', 'needs_review' => false]);
        self::assertTrue($page->hasMore);
        self::assertFalse($page->data[0]->new_contact);
        self::assertSame('Bearer test-access', $this->transport->received[0]->headers['Authorization']);
        self::assertArrayNotHasKey('X-Auth-Token', $this->transport->received[0]->headers);
        self::assertStringContainsString('cursor%5Bgt%5D=v1.plus%2B%2F&needs_review=false', $this->transport->received[0]->url);
        $this->transport->enqueue(200, ['external_id' => 'ext', 'source_submitted_at' => '2026-12-06T09:00:00Z']);
        $link = ['contact' => '/contacts/selected', 'revision' => str_repeat('b', 64)];
        $result = $client->formSubmissions->linkContact('id', $link);
        self::assertSame('2026-12-06', $result->source_submitted_at?->format('Y-m-d'));
        self::assertSame($link, json_decode((string) $this->transport->received[1]->body, true, flags: JSON_THROW_ON_ERROR));
    }

    public function testTemplateSearchEncodesTheChannelsIndividually(): void
    {
        $this->transport->enqueue(200, ['hydra:member' => []]);
        $this->client->subscriptionFormTemplates->list(['audience' => 'aud', 'type' => 'popup', 'channels[]' => ['email', 'sms']]);
        self::assertStringContainsString('channels%5B%5D=email&channels%5B%5D=sms', $this->transport->received[0]->url);
    }
}
