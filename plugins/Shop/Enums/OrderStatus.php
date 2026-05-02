<?php

namespace Plugins\Shop\Enums;

enum OrderStatus: string
{
    case PendingPayment = 'pending_payment';
    case Processing     = 'processing';
    case Shipped        = 'shipped';
    case Delivered      = 'delivered';
    case Cancelled      = 'cancelled';
    case Refunded       = 'refunded';

    public function label(): string
    {
        return match ($this) {
            self::PendingPayment => 'Pending Payment',
            self::Processing     => 'Processing',
            self::Shipped        => 'Shipped',
            self::Delivered      => 'Delivered',
            self::Cancelled      => 'Cancelled',
            self::Refunded       => 'Refunded',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::PendingPayment => 'yellow',
            self::Processing     => 'blue',
            self::Shipped        => 'indigo',
            self::Delivered      => 'green',
            self::Cancelled      => 'red',
            self::Refunded       => 'gray',
        };
    }

    /** Statuses an admin may transition an order into. */
    /** @return array<int, self> */
    public function allowedTransitions(): array
    {
        return match ($this) {
            self::PendingPayment => [self::Processing, self::Cancelled],
            self::Processing     => [self::Shipped, self::Cancelled],
            self::Shipped        => [self::Delivered],
            self::Delivered      => [self::Refunded],
            self::Cancelled      => [],
            self::Refunded       => [],
        };
    }

    public function isFinal(): bool
    {
        return match ($this) {
            self::Delivered, self::Cancelled, self::Refunded => true,
            default => false,
        };
    }
}
