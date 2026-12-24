<?php

// AUTO-GENERATED FROM EASYMAILING OPENAPI. DO NOT EDIT BY HAND.
// Run `composer generate` to refresh.

declare(strict_types=1);

namespace Easymailing\Sdk\Generated\Enum;

enum PublicFormConfirmationStatus: string
{
    case NotRequired = 'not_required';
    case Pending = 'pending';
    case Complete = 'complete';
    case Expired = 'expired';
    case Superseded = 'superseded';
}
