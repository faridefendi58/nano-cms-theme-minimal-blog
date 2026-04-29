<?php

namespace Plugins\Membership\Enums;

enum SubscriptionStatus: string
{
    case Pending = 'pending';
    case Active  = 'active';
    case Expired = 'expired';
}
