<?php

namespace App\Enums;

enum MembershipStatus: string
{
    case Inactive = 'inactive';
    case Active   = 'active';
}
