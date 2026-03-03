<?php

declare(strict_types=1);

namespace BigTeddies\CouponOnMobile\Api;

use BigTeddies\CouponOnMobile\Api\Data\CouponOnMobileInterface;
use BigTeddies\CouponOnMobile\Api\Data\ResponseInterface;
use BigTeddies\CouponOnMobile\Model\Data\CouponOnMobile;
use BigTeddies\CouponOnMobile\Model\ResourceModel\CouponMobile\Collection;

interface CouponOnMobileRepositoryInterface
{
    public function getAllMobileCoupons(): Collection;

    /**
     * Retrieves a coupon based on the given code.
     *
     * @param string $code The code of the coupon to retrieve.
     * @return CouponOnMobile|null The coupon associated with the specified code.
     */
    public function getCouponByCode(string $code): ?CouponOnMobile;

    /**
     * Saves the provided coupon data.
     *
     * @param CouponOnMobileInterface $data The coupon data to be saved.
     * @return ResponseInterface
     */
    public function saveCoupon(CouponOnMobileInterface $data): ResponseInterface;

    /**
     * Deletes a coupon identified by its code.
     *
     * @param string $code The unique code of the coupon to be deleted.
     * @return ResponseInterface
     */
    public function deleteCoupon(string $code): ResponseInterface;
}
