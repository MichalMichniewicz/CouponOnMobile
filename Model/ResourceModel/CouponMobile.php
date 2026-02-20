<?php

declare(strict_types=1);

namespace BigTeddies\CouponOnMobile\Model\ResourceModel;

use Magento\Framework\Model\ResourceModel\Db\AbstractDb;

class CouponMobile extends AbstractDb
{
    protected function _construct()
    {
        $this->_init('salesrule_coupon_onmobile', 'entity_id');
    }
}
