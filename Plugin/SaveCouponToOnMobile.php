<?php

declare(strict_types=1);

namespace BigTeddies\CouponOnMobile\Plugin;

use BigTeddies\CouponOnMobile\Model\CouponOnMobileRepository;
use Exception;
use Magento\Framework\App\Request\Http;
use Magento\SalesRule\Model\Coupon;

class SaveCouponToOnMobile
{
    /**
     * @param CouponOnMobileRepository $repository
     * @param Http $request
     */
    public function __construct(
        private readonly CouponOnMobileRepository $repository,
        private readonly Http $request
    ) {
    }

    /**
     * Executes after a Coupon object is saved. Updates the 'on_mobile' property
     * in the repository using the provided request data.
     *
     * @param Coupon $subject The Coupon object before save operation.
     * @param Coupon $result The Coupon object after save operation.
     * @return Coupon The Coupon object after performing any additional operations.
     * @throws Exception
     */
    public function afterSave(Coupon $subject, Coupon $result): Coupon
    {
        $couponId = $result->getCouponId();

        if (!$couponId) {
            return $result;
        }

        $data = $this->request->getPostValue();

        if (!isset($data['on_mobile'])) {
            $data['on_mobile'] = 0;
        }

        $this->repository->saveOnMobile((int) $couponId, (int) $data['on_mobile']);

        return $result;
    }
}
