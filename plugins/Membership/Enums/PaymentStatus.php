<?php

namespace Plugins\Membership\Enums;

enum PaymentStatus: string
{
    case Pending  = 'pending';
    case Approved = 'approved';
    case Rejected = 'rejected';
}
