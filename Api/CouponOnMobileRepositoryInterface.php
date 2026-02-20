<?php

declare(strict_types=1);

namespace BigTeddies\CouponOnMobile\Api;

use Magento\SalesRule\Api\Data\CouponInterface;
use Magento\SalesRule\Model\Coupon;
use Magento\SalesRule\Model\ResourceModel\Coupon\Collection;

interface CouponOnMobileRepositoryInterface
{
    /**
     * Retrieves a collection of all mobile coupons.
     *
     * @return Collection A collection containing all mobile coupons.
     */
    public function getAllMobileCoupons(): Collection;

    /**
     * Retrieves a coupon based on the given code.
     *
     * @param string $code The code of the coupon to retrieve.
     * @return Coupon|null The coupon associated with the specified code.
     */
    public function getCouponByCode(string $code): ?Coupon;

    /**
     * Saves the provided coupon data.
     *
     * @param CouponInterface $data The coupon data to be saved.
     * @return array<string, bool> The result of the save operation, including status and related details.
     */
    public function saveCoupon(CouponInterface $data): array;

    /**
     * Deletes a coupon identified by its code.
     *
     * @param string $code The unique code of the coupon to be deleted.
     * @return array<string, bool> An array containing the result of the deletion operation.
     */
    public function deleteCoupon(string $code): array;
}
