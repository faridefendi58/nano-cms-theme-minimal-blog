<?php

namespace Plugins\Shop\Tests\Unit;

use PHPUnit\Framework\Attributes\Test;
use Plugins\Shop\Enums\CouponType;
use Plugins\Shop\Models\Coupon;
use Plugins\Shop\Tests\ShopTestCase;

class CouponModelTest extends ShopTestCase
{

    // -------------------------------------------------------------------------
    // calculateDiscount
    // -------------------------------------------------------------------------

    #[Test]
    public function percentageCouponCalculatesDiscount(): void
    {
        $coupon = new Coupon(['type' => CouponType::Percentage, 'value' => '20.00']);

        $this->assertEqualsWithDelta(20.00, $coupon->calculateDiscount(100.00), 0.001);
    }

    #[Test]
    public function fixedCouponCalculatesDiscount(): void
    {
        $coupon = new Coupon(['type' => CouponType::Fixed, 'value' => '15.00']);

        $this->assertEqualsWithDelta(15.00, $coupon->calculateDiscount(100.00), 0.001);
    }

    #[Test]
    public function fixedCouponDoesNotExceedSubtotal(): void
    {
        $coupon = new Coupon(['type' => CouponType::Fixed, 'value' => '200.00']);

        $discount = $coupon->calculateDiscount(50.00);

        $this->assertLessThanOrEqual(50.00, $discount);
    }

    // -------------------------------------------------------------------------
    // isUsable / isApplicableTo
    // -------------------------------------------------------------------------

    #[Test]
    public function inactiveCouponIsNotUsable(): void
    {
        $coupon = Coupon::create([
            'code'       => 'INACTIVE',
            'type'       => CouponType::Percentage,
            'value'      => 10,
            'is_active'  => false,
            'uses_count' => 0,
        ]);

        $this->assertFalse($coupon->isUsable());
    }

    #[Test]
    public function expiredCouponIsNotUsable(): void
    {
        $coupon = Coupon::create([
            'code'       => 'EXPIRED',
            'type'       => CouponType::Percentage,
            'value'      => 10,
            'is_active'  => true,
            'expires_at' => now()->subDay(),
            'uses_count' => 0,
        ]);

        $this->assertFalse($coupon->isUsable());
    }

    #[Test]
    public function exhaustedCouponIsNotUsable(): void
    {
        $coupon = Coupon::create([
            'code'       => 'EXHAUSTED',
            'type'       => CouponType::Percentage,
            'value'      => 10,
            'is_active'  => true,
            'max_uses'   => 5,
            'uses_count' => 5,
        ]);

        $this->assertFalse($coupon->isUsable());
    }

    #[Test]
    public function couponRequiringMinimumOrderIsNotApplicableBelowThreshold(): void
    {
        $coupon = Coupon::create([
            'code'          => 'MINORDER',
            'type'          => CouponType::Percentage,
            'value'         => 10,
            'is_active'     => true,
            'minimum_order' => 100.00,
            'uses_count'    => 0,
        ]);

        $this->assertFalse($coupon->isApplicableTo(50.00));
        $this->assertTrue($coupon->isApplicableTo(100.00));
    }
}
