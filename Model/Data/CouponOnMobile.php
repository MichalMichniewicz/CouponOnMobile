<?php

declare(strict_types=1);

namespace BigTeddies\CouponOnMobile\Model\Data;

use BigTeddies\CouponOnMobile\Api\Data\CouponOnMobileInterface;
use BigTeddies\CouponOnMobile\Model\ResourceModel\CouponMobile as ResourceModel;
use Magento\Framework\Model\AbstractExtensibleModel;

class CouponOnMobile extends AbstractExtensibleModel implements CouponOnMobileInterface
{
    const string KEY_COUPON_ID = 'coupon_id';
    const string KEY_RULE_ID = 'rule_id';
    const string KEY_ON_MOBILE = 'on_mobile';
    const string KEY_CODE = 'code';
    const string KEY_MOBILE_ID = 'entity_id';
    const string KEY_USAGE_LIMIT = 'usage_limit';
    const string KEY_USAGE_PER_CUSTOMER = 'usage_per_customer';
    const string KEY_TIMES_USED = 'times_used';
    const string KEY_IS_PRIMARY = 'is_primary';
    const string KEY_TYPE = 'type';

    protected function _construct()
    {
        parent::_construct();
        $this->_init(ResourceModel::class);
    }

    /**
     * Retrieves the mobile ID.
     *
     * @return int|null The mobile ID or null if not set.
     */
    public function getMobileId(): ?int
    {
        return $this->getData(self::KEY_MOBILE_ID);
    }

    /**
     * Sets the mobile ID.
     *
     * @param int $id The mobile ID to set.
     * @return CouponOnMobileInterface The instance of the interface with the updated mobile ID.
     */
    public function setMobileId(int $id): CouponOnMobileInterface
    {
        return $this->setData(self::KEY_MOBILE_ID, $id);
    }

    /**
     * Retrieves the coupon ID.
     *
     * @return int|null The coupon ID or null if not set.
     */
    public function getCouponId(): ?int
    {
        return $this->getData(self::KEY_COUPON_ID);
    }

    /**
     * Sets the coupon ID.
     *
     * @param mixed $couponId The coupon ID to set.
     * @return CouponOnMobileInterface The instance of the class for method chaining.
     */
    public function setCouponId($couponId): CouponOnMobileInterface
    {
        return $this->setData(self::KEY_COUPON_ID, $couponId);
    }

    /**
     * Retrieves the rule ID.
     *
     * @return int|null The rule ID or null if not set.
     */
    public function getRuleId(): ?int
    {
        return (int) $this->getData(self::KEY_RULE_ID);
    }

    /**
     * Sets the rule ID.
     *
     * @param int $ruleId The rule ID to set.
     * @return CouponOnMobileInterface The instance of the class for method chaining.
     */
    public function setRuleId(int $ruleId): CouponOnMobileInterface
    {
        return $this->setData(self::KEY_RULE_ID, $ruleId);
    }

    /**
     * Retrieves the on-mobile status.
     *
     * @return bool|null True if on mobile, false if not, or null if not set.
     */
    public function getOnMobile(): ?bool
    {
        return (bool) $this->getData(self::KEY_ON_MOBILE);
    }

    /**
     * Sets the on mobile status.
     *
     * @param bool $onMobile Indicates whether the coupon is available on mobile.
     * @return CouponOnMobileInterface Instance of the current object.
     */
    public function setOnMobile(bool $onMobile): CouponOnMobileInterface
    {
        return $this->setData(self::KEY_ON_MOBILE, $onMobile);
    }

    /**
     * Retrieves the code associated with the current instance.
     *
     * @return string The code string.
     */
    public function getCode(): string
    {
        return $this->getData(self::KEY_CODE);
    }

    /**
     * Sets the code for the coupon.
     *
     * @param string $code The coupon code to set.
     * @return CouponOnMobileInterface
     */
    public function setCode(string $code): CouponOnMobileInterface
    {
        return $this->setData(self::KEY_CODE, $code);
    }

    /**
     * Retrieves the usage limit value.
     *
     * @return int The usage limit as an integer.
     */
    public function getUsageLimit(): int
    {
        return (int) $this->getData(self::KEY_USAGE_LIMIT);
    }

    /**
     * Sets the usage limit for the coupon.
     *
     * @param int $usageLimit The maximum number of times the coupon can be used.
     * @return CouponOnMobileInterface The current instance with the updated usage limit.
     */
    public function setUsageLimit(int $usageLimit): CouponOnMobileInterface
    {
        return $this->setData(self::KEY_USAGE_LIMIT, $usageLimit);
    }

    /**
     * Retrieves the usage limit per customer for the coupon.
     *
     * @return int The maximum number of times a single customer can use the coupon.
     */
    public function getUsagePerCustomer(): int
    {
        return (int) $this->getData(self::KEY_USAGE_PER_CUSTOMER);
    }

    /**
     * Sets the usage limit per customer for the coupon.
     *
     * @param int $usagePerCustomer The maximum number of times the coupon can be used by a single customer.
     * @return CouponOnMobileInterface The current instance with the updated usage limit per customer.
     */
    public function setUsagePerCustomer(int $usagePerCustomer): CouponOnMobileInterface
    {
        return $this->setData(self::KEY_USAGE_PER_CUSTOMER, $usagePerCustomer);
    }

    /**
     * Retrieves the number of times the coupon has been used.
     *
     * @return int The number of times the coupon has been used.
     */
    public function getTimesUsed(): int
    {
        return (int) $this->getData(self::KEY_TIMES_USED);
    }

    /**
     * Sets the number of times the coupon has been used.
     *
     * @param int $timesUsed The number of times the coupon has been utilized.
     * @return CouponOnMobileInterface The current instance with the updated times used value.
     */
    public function setTimesUsed(int $timesUsed): CouponOnMobileInterface
    {
        return $this->setData(self::KEY_TIMES_USED, $timesUsed);
    }

    /**
     * Retrieves the primary status.
     *
     * @return int The primary status value.
     */
    public function getIsPrimary(): int
    {
        return (int) $this->getData(self::KEY_IS_PRIMARY);
    }

    /**
     * Sets whether the coupon is marked as primary.
     *
     * @param int $isActive The value indicating if the coupon is primary (e.g., 1 for true, 0 for false).
     * @return CouponOnMobileInterface The current instance with the updated primary status.
     */
    public function setIsPrimary(int $isActive): CouponOnMobileInterface
    {
        return $this->setData(self::KEY_IS_PRIMARY, $isActive);
    }

    /**
     * Retrieves the type of the entity.
     *
     * @return int The type value of the entity.
     */
    public function getType(): int
    {
        return (int) $this->getData(self::KEY_TYPE);
    }

    /**
     * Sets the type for the coupon.
     *
     * @param int $isActive The type identifier indicating the state of the coupon.
     * @return CouponOnMobileInterface The current instance with the updated type.
     */
    public function setType(int $isActive): CouponOnMobileInterface
    {
        return $this->setData(self::KEY_TYPE, $isActive);
    }
}
