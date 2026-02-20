<?php

declare(strict_types=1);

namespace BigTeddies\CouponOnMobile\Api;

use BigTeddies\CouponOnMobile\Api\Data\ResponseInterface;
use Magento\SalesRule\Api\Data\CouponInterface;

/**
 * Coupon management interface.
 * @api
 */
interface CouponManagementInterface
{
    /**
     * Return all mobile coupons.
     *
     * @return \Magento\SalesRule\Api\Data\CouponInterface[]
     */
    public function getList(): array;

    /**
     * Add new mobile coupon.
     *
     * @param CouponInterface $coupon
     * @return \BigTeddies\CouponOnMobile\Api\Data\ResponseInterface Response.
     */
    public function addCoupon(CouponInterface $coupon): ResponseInterface;

    /**
     * Remove by code.
     *
     * @param string $couponCode
     * @return \BigTeddies\CouponOnMobile\Api\Data\ResponseInterface Response.
     */
    public function removeCoupon(string $couponCode): ResponseInterface;
}
