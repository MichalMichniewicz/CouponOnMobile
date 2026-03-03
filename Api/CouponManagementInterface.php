<?php

declare(strict_types=1);

namespace BigTeddies\CouponOnMobile\Api;

use BigTeddies\CouponOnMobile\Api\Data\ResponseInterface;
use BigTeddies\CouponOnMobile\Api\Data\CouponOnMobileInterface;

/**
 * Coupon management interface.
 * @api
 */
interface CouponManagementInterface
{
    /**
     * Return all mobile coupons.
     *
     * @return \BigTeddies\CouponOnMobile\Api\Data\CouponOnMobileInterface[]
     */
    public function getList(): array;

    /**
     * Add new mobile coupon.
     *
     * @param CouponOnMobileInterface $coupon
     * @return \BigTeddies\CouponOnMobile\Api\Data\ResponseInterface Response.
     */
    public function addCoupon(CouponOnMobileInterface $coupon): ResponseInterface;

    /**
     * Remove by code.
     *
     * @param string $couponCode
     * @return \BigTeddies\CouponOnMobile\Api\Data\ResponseInterface Response.
     */
    public function removeCoupon(string $couponCode): ResponseInterface;
}
