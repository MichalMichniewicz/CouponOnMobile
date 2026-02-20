<?php

declare(strict_types=1);

namespace BigTeddies\CouponOnMobile\Model;

use BigTeddies\CouponOnMobile\Model\ResourceModel\CouponMobile as CouponMobileResource;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Model\AbstractModel;

class CouponMobile extends AbstractModel
{
    /**
     * @throws LocalizedException
     */
    protected function _construct()
    {
        $this->_init(CouponMobileResource::class);
    }
}
