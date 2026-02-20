<?php

declare(strict_types=1);

namespace BigTeddies\CouponOnMobile\Model\ResourceModel\Coupon;

use Magento\SalesRule\Model\ResourceModel\Rule\Collection as OriginalCollection;

class Collection extends OriginalCollection
{
    /**
     * Initializes the select statement for the collection by joining additional table data.
     *
     * Joins the `salesrule_coupon_onmobile` table to the existing collection query to include the `on_mobile` field
     * based on the relationship between `coupon_id` in the `rule_coupons` table and `coupon_id` in the `salesrule_coupon_onmobile` table.
     *
     * @return Collection|static The updated collection instance.
     */
    public function _initSelect(): Collection|static
    {
        parent::_initSelect();

        $this->getSelect()->joinLeft(
            ['scm' => $this->getTable('salesrule_coupon_onmobile')],
            'rule_coupons.coupon_id = scm.coupon_id',
            ['on_mobile']
        );

        return $this;
    }
}
