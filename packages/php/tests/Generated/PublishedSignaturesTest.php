<?php

declare(strict_types=1);

namespace Easymailing\Sdk\Tests\Generated;

use Easymailing\Sdk\Easymailing;
use Easymailing\Sdk\Generated\Dto\AutomationStep_AutomationStepDelay_automation_step_write_update_step_delay;
use Easymailing\Sdk\Generated\Dto\BookingPage_booking_page_read;
use Easymailing\Sdk\Generated\Dto\MeetingCalendar_meeting_calendar_read;
use Easymailing\Sdk\Generated\Dto\Member_member_action_member_subscribe;
use Easymailing\Sdk\Generated\Enum\ActivityChannel;
use Easymailing\Sdk\Generated\Enum\ActivityReferenceKind;
use Easymailing\Sdk\Generated\Enum\BookingCalendarCheckStatus;
use Easymailing\Sdk\Generated\Enum\BookingLocation;
use Easymailing\Sdk\Generated\Enum\BookingPageCheckStatus;
use Easymailing\Sdk\Generated\Enum\EmailSequenceExitReason;
use Easymailing\Sdk\Generated\Enum\MeetingConferenceInput;
use Easymailing\Sdk\Generated\Enum\MeetingWriteError;
use Easymailing\Sdk\Generated\Enum\WebhookEventType;
use Easymailing\Sdk\Tests\Helpers\MockTransport;
use PHPUnit\Framework\TestCase;

final class PublishedSignaturesTest extends TestCase
{
    private MockTransport $transport;
    private Easymailing $client;

    protected function setUp(): void
    {
        $this->transport = new MockTransport();
        $this->client = new Easymailing(apiKey: 'test', baseUrl: 'https://api.test', transport: $this->transport);
    }

    public function testMemberSubscriptionStillAcceptsThePublishedDto(): void
    {
        $this->transport->enqueue(200, []);
        $body = new Member_member_action_member_subscribe(channels: ['email']);
        $this->client->audiences('a')->members->subscribe('m', $body);
        self::assertJsonStringEqualsJsonString('{"channels":["email"]}', (string) $this->transport->received[0]->body);
    }

    public function testAutomationStepStillAcceptsThePublishedDto(): void
    {
        $this->transport->enqueue(200, []);
        $body = new AutomationStep_AutomationStepDelay_automation_step_write_update_step_delay(parent: 'p');
        $this->client->automations('a')->automationSteps->updateDelay('s', $body);
        self::assertStringContainsString('"parent":"p"', (string) $this->transport->received[0]->body);
    }

    public function testNewFiltersDoNotShiftPositionalSearchArguments(): void
    {
        $this->transport->enqueue(200, ['hydra:member' => [], 'hydra:totalItems' => 0]);
        $this->client->members->search(null, null, null, null, 'form', 'sms', 'source', 'group', 'signup');
        parse_str((string) parse_url($this->transport->received[0]->url, PHP_URL_QUERY), $query);
        self::assertSame([
            'email_opt_in_source' => 'form',
            'sms_opt_in_source' => 'sms',
            'source' => 'source',
            'groups' => 'group',
            'suscription_form' => 'signup',
        ], $query);
    }

    public function testExistingCalendarArgumentsAreNotShiftedByNewOptions(): void
    {
        $calendar = new MeetingCalendar_meeting_calendar_read('a@example.test', 'cal', 'connection', '/cal', 'name', true, 'uuid', false);
        self::assertSame('connection', $calendar->connection_uuid);
        self::assertSame('uuid', $calendar->uuid);
        self::assertFalse($calendar->writable);
        self::assertNull($calendar->provider);
    }

    public function testCalendarStatusRetainsEnumIdentityForPreviouslySupportedValues(): void
    {
        $existing = BookingPage_booking_page_read::fromArray(['calendar_status' => 'ok']);
        self::assertSame(BookingPageCheckStatus::Ok, $existing->calendar_status);
        self::assertSame('missing', (new BookingPage_booking_page_read(BookingPageCheckStatus::Missing))->toArray()['calendar_status']);
        $new = BookingPage_booking_page_read::fromArray(['calendar_status' => 'location_unsupported']);
        self::assertSame(BookingCalendarCheckStatus::LocationUnsupported, $new->calendar_status);
        self::assertSame('location_unsupported', $new->toArray()['calendar_status']);
    }

    public function testResponseEnumsAcceptTheAdditionalValues(): void
    {
        self::assertSame(ActivityChannel::Whatsapp, ActivityChannel::from('whatsapp'));
        self::assertSame(ActivityReferenceKind::AutomationWorkflow, ActivityReferenceKind::from('automation_workflow'));
        self::assertSame(BookingLocation::MicrosoftTeams, BookingLocation::from('microsoft_teams'));
        self::assertSame(MeetingConferenceInput::MicrosoftTeams, MeetingConferenceInput::from('microsoft_teams'));
        self::assertSame(MeetingWriteError::SendUpdatesUnsupported, MeetingWriteError::from('send_updates_unsupported'));
        self::assertSame(EmailSequenceExitReason::ResponsibleUnavailable, EmailSequenceExitReason::from('responsible_unavailable'));
        self::assertSame(WebhookEventType::MemberWhatsappSubscribed, WebhookEventType::from('member_whatsapp_subscribed'));
        self::assertSame(WebhookEventType::MemberWhatsappUnsubscribed, WebhookEventType::from('member_whatsapp_unsubscribed'));
    }
}
