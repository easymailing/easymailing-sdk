<?php

// AUTO-GENERATED FROM EASYMAILING OPENAPI. DO NOT EDIT BY HAND.
// Run `composer generate` to refresh.

declare(strict_types=1);

namespace Easymailing\Sdk\Generated\Enum;

enum ExternalFormTarget: string
{
    case Email = 'email';
    case Phone = 'phone';
    case FirstName = 'first_name';
    case LastName = 'last_name';
    case Answer = 'answer';
    case Message = 'message';
    case Privacy = 'privacy';
    case Integer = 'integer';
    case Decimal = 'decimal';
    case Boolean = 'boolean';
    case List = 'list';
    case Attribute = 'attribute';
}
