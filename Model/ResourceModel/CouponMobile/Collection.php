<?php

declare(strict_types=1);

namespace BigTeddies\CouponOnMobile\Model\ResourceModel\CouponMobile;

use BigTeddies\CouponOnMobile\Model\CouponMobile as Model;
use BigTeddies\CouponOnMobile\Model\ResourceModel\CouponMobile as ResourceModel;
use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;

class Collection extends AbstractCollection
{
    protected $_idFieldName = 'entity_id';

    protected function _construct()
    {
        $this->_init(Model::class, ResourceModel::class);
    }

    public function _initSelect()
    {
        parent::_initSelect();

        $this->getSelect()->joinLeft(
            ['sc' => $this->getTable('salesrule_coupon')],
            'main_table.coupon_id = sc.coupon_id',
            ['rule_id', 'code']
        );

        return $this;
    }
}
