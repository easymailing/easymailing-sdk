<?php

// AUTO-GENERATED FROM EASYMAILING OPENAPI. DO NOT EDIT BY HAND.
// Run `composer generate` to refresh.

declare(strict_types=1);

namespace Easymailing\Sdk\Generated\Enum;

enum FormSubmissionContactState: string
{
    case Available = 'available';
    case Restricted = 'restricted';
    case Deleted = 'deleted';
    case Review = 'review';
}
