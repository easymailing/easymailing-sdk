<?php

// AUTO-GENERATED FROM EASYMAILING OPENAPI. DO NOT EDIT BY HAND.
// Run `composer generate` to refresh.

declare(strict_types=1);

namespace Easymailing\Sdk\Generated\Enum;

enum PublicFormChannelSubscriptionStatus: string
{
    case Subscribed = 'subscribed';
    case AlreadySubscribed = 'already_subscribed';
    case Pending = 'pending';
    case Expired = 'expired';
    case NotSubscribed = 'not_subscribed';
    case NotRequested = 'not_requested';
}
