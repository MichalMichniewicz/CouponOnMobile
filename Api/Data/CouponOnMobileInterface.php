<?php

declare(strict_types=1);

namespace BigTeddies\CouponOnMobile\Api\Data;

interface CouponOnMobileInterface
{
    /**
     * Retrieves the ID.
     *
     * @return int|null The ID or null if not set.
     */
    public function getMobileId(): ?int;

    /**
     * Sets the ID.
     *
     * @param int $id The ID to set.
     * @return CouponOnMobileInterface The current instance for method chaining.
     */
    public function setMobileId(int $id): CouponOnMobileInterface;

    /**
     * Retrieves the coupon ID.
     *
     * @return int|null The coupon ID or null if not set.
     */
    public function getCouponId(): ?int;

    /**
     * Sets the coupon ID.
     *
     * @param mixed $couponId The coupon ID to set.
     * @return CouponOnMobileInterface The instance of the class implementing the interface.
     */
    public function setCouponId($couponId): CouponOnMobileInterface;

    /**
     * Retrieves the rule ID.
     *
     * @return int|null The rule ID or null if not set.
     */
    public function getRuleId(): ?int;

    /**
     * Sets the rule ID for the coupon on mobile interface.
     *
     * @param int $ruleId The ID of the rule to be set.
     * @return CouponOnMobileInterface Returns the current instance of the interface.
     */
    public function setRuleId(int $ruleId): CouponOnMobileInterface;

    /**
     * Retrieves the mobile-specific status.
     *
     * @return bool|null Returns true if enabled on mobile, false if not, or null if undefined.
     */
    public function getOnMobile(): ?bool;

    /**
     * Sets the on-mobile status for the coupon on mobile interface.
     *
     * @param bool $onMobile Indicates whether the coupon is available on mobile.
     * @return CouponOnMobileInterface Returns the current instance of the interface.
     */
    public function setOnMobile(bool $onMobile): CouponOnMobileInterface;

    /**
     * Retrieves the coupon code if available.
     *
     * @return string The coupon code or null if not set.
     */
    public function getCode(): string;

    /**
     * Sets the coupon code.
     *
     * @param string $code The coupon code to set.
     * @return CouponOnMobileInterface Returns the instance of the CouponOnMobileInterface for method chaining.
     */
    public function setCode(string $code): CouponOnMobileInterface;

    /**
     * Retrieves the usage limit value.
     *
     * @return int The maximum number of times the feature or resource can be utilized.
     */
    public function getUsageLimit(): int;

    /**
     * @param int $usageLimit
     * @return CouponOnMobileInterface
     */
    public function setUsageLimit(int $usageLimit): CouponOnMobileInterface;

    /**
     * @return int
     */
    public function getUsagePerCustomer(): int;

    /**
     * @param int $usagePerCustomer
     * @return CouponOnMobileInterface
     */
    public function setUsagePerCustomer(int $usagePerCustomer): CouponOnMobileInterface;

    /**
     * @return int
     */
    public function getTimesUsed(): int;

    /**
     * @param int $timesUsed
     * @return CouponOnMobileInterface
     */
    public function setTimesUsed(int $timesUsed): CouponOnMobileInterface;

    /**
     * Retrieves whether the primary flag is set.
     *
     * @return int
     */
    public function getIsPrimary(): int;

    /**
     * @param int $isActive
     * @return CouponOnMobileInterface
     */
    public function setIsPrimary(int $isActive): CouponOnMobileInterface;

    /**
     * @return int
     */
    public function getType(): int;

    /**
     * @param int $isActive
     * @return CouponOnMobileInterface
     */
    public function setType(int $isActive): CouponOnMobileInterface;
}
