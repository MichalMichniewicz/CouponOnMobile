<?php

declare(strict_types=1);

namespace BigTeddies\CouponOnMobile\Model;

use Exception;
use BigTeddies\CouponOnMobile\Api\CouponManagementInterface;
use BigTeddies\CouponOnMobile\Api\Data\CouponOnMobileInterface;
use BigTeddies\CouponOnMobile\Api\Data\ResponseInterface;
use BigTeddies\CouponOnMobile\Model\CouponOnMobileRepository;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Exception\NoSuchEntityException;

class CouponManagement implements CouponManagementInterface
{
    public function __construct(
        private readonly CouponOnMobileRepository $couponOnMobileRepository,
    ) {
    }

    /**
     * Retrieves a list of mobile coupons from the repository.
     *
     * @return array<string, int> An array containing the data of mobile coupons.
     */
    public function getList(): array
    {
        $coupons = $this->couponOnMobileRepository->getAllMobileCoupons();
        return $coupons->getData();
    }

    /**
     * Adds a coupon to the coupon repository and returns a response indicating success or failure.
     *
     * @param CouponOnMobileInterface $coupon The coupon entity to be added.
     * @return ResponseInterface A response object containing the result of the operation.
     * @throws Exception
     */
    public function addCoupon(CouponOnMobileInterface $coupon): ResponseInterface
    {
        return $this->couponOnMobileRepository->saveCoupon($coupon);
    }

    /**
     * Removes a coupon from the coupon repository and returns a response indicating success or failure.
     *
     * @param string $couponCode The unique code of the coupon to be removed.
     * @return ResponseInterface A response object containing the result of the operation.
     * @throws LocalizedException
     * @throws NoSuchEntityException
     */
    public function removeCoupon(string $couponCode): ResponseInterface
    {
        return $this->couponOnMobileRepository->deleteCoupon($couponCode);
    }
}
