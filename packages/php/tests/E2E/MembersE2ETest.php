<?php

declare(strict_types=1);

namespace Easymailing\Sdk\Tests\E2E;

final class MembersE2ETest extends E2EEnv
{
    public function testMemberLifecycleAndActions(): void
    {
        $em = $this->makeClient();
        $input = $this->audienceInput($em, 'members');
        $audience = $em->audiences->create($input);
        self::assertNotNull($audience->uuid);
        $audienceUuid = $audience->uuid;
        $email = 'qa-'.time().'@example.com';

        $member = $em->audiences($audienceUuid)->members->create(
            ['email' => $email], disableDoubleOptIn: true, disableWelcomeEmail: true,
        );
        self::assertSame($email, $member->email);
        self::assertNotNull($member->uuid);
        $memberUuid = $member->uuid;

        $subscribed = $em->audiences($audienceUuid)->members->subscribe($memberUuid, ['channels' => ['email']]);
        self::assertSame('suscriber.status.confirmed', $subscribed->status?->value);

        $unsubscribed = $em->audiences($audienceUuid)->members->unsubscribe($memberUuid, ['channels' => ['email']]);
        self::assertSame('suscriber.status.unsuscribed.admin', $unsubscribed->status?->value);

        $found = $em->members->search(email: $email);
        self::assertGreaterThanOrEqual(1, count($found->data));

        // Note: /audiences/{uuid} has no DELETE op, the audience persists.
    }
}
