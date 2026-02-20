<?php

declare(strict_types=1);

namespace BigTeddies\CouponOnMobile\Model;

use BigTeddies\CouponOnMobile\Api\CouponOnMobileRepositoryInterface;
use Exception;
use Magento\Framework\App\ResourceConnection;
use Magento\Framework\Exception\InputException;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\SalesRule\Api\Data\CouponInterface;
use Magento\SalesRule\Model\Coupon;
use Magento\SalesRule\Model\CouponRepository;
use Magento\SalesRule\Model\ResourceModel\Coupon\Collection;
use Magento\SalesRule\Model\ResourceModel\Coupon\CollectionFactory as CouponCollectionFactory;
use Magento\SalesRule\Model\RuleRepository;


class CouponOnMobileRepository implements CouponOnMobileRepositoryInterface
{
    /**
     * @param ResourceConnection $resource
     * @param CouponCollectionFactory $couponCollectionFactory
     * @param CouponRepository $couponRepository
     * @param RuleRepository $ruleRepository
     */
    public function __construct(
        private readonly ResourceConnection $resource,
        private readonly CouponCollectionFactory $couponCollectionFactory,
        private readonly CouponRepository $couponRepository,
        private readonly RuleRepository $ruleRepository
    ) {
    }

    /**
     * Retrieves a collection of all mobile coupons.
     *
     * @return Collection Collection containing coupons filtered for mobile usage.
     */
    public function getAllMobileCoupons(): Collection
    {
        $collection = $this->getCouponCollection();
        $collection->addFieldToFilter('on_mobile', 1);

        return $collection;
    }

    /**
     * Retrieves a coupon by its code.
     *
     * @param string $code The code of the coupon to retrieve.
     * @return Coupon|null The coupon matching the provided code, or null if no match is found.
     */
    public function getCouponByCode(string $code): ?Coupon
    {
        $collection = $this->getCouponCollection();
        $collection->addFieldToFilter('code', $code);

        /** @var Coupon|null $coupon */
        $coupon = $collection->getFirstItem();
        if (!$coupon->getId()) {
            return null;
        }

        return $coupon;

    }

    /**
     * @param CouponInterface $data
     * @return array|bool[]
     * @throws Exception
     */
    public function saveCoupon(CouponInterface $data): array
    {
        try {
            $rule = $this->ruleRepository->getById($data->getRuleId());
            $rule->setCouponType('2');
            $rule->setIsActive(true);
            $this->ruleRepository->save($rule);
            $coupon = $this->couponRepository->save($data);
            $this->saveOnMobile((int) $coupon->getId(), 1);
        }
        catch (LocalizedException $e) {
            return [
                'message' => $e->getMessage(),
                'success' => false
            ];
        }

        return [
            'message' => 'Coupon was saved',
            'success' => true
        ];
    }

    /**
     * Deletes a coupon by its code if it exists and is mobile-compatible.
     *
     * @param string $code The unique code of the coupon to be deleted.
     * @return array An array containing a success status and a corresponding message.
     * @throws LocalizedException
     * @throws NoSuchEntityException
     * @throws InputException
     */
    public function deleteCoupon(string $code): array
    {
        $coupon = $this->getCouponByCode($code);

        if (!$coupon) {
            return [
                'message' => 'Coupon not found',
                'success' => false
            ];
        }

        if (!$coupon->getOnMobile()) {
            return [
                'message' => 'Coupon is not mobile',
                'success' => false
            ];
        }

        $rule = $this->ruleRepository->getById($coupon->getRuleId());
        $rule->setCouponType('1');
        $rule->setIsActive(false);
        $this->ruleRepository->save($rule);

        return [
            'message' => 'Coupon was delete',
            'success' => true
        ];
    }

    /**
     * Retrieves the base coupon collection with additional filtering and joins applied.
     *
     * @return Collection Collection containing the modified coupon data.
     */
    private function getCouponCollection(): Collection
    {
        $collection = $this->couponCollectionFactory->create();
        $collection->setPageSize(1);
        $collection->getSelect()->joinLeft(
            ['scm' => $collection->getTable('salesrule_coupon_onmobile')],
            'main_table.coupon_id = scm.coupon_id',
            ['on_mobile']
        );

        return $collection;
    }

    /**
     * Saves or updates mobile-specific coupon data in the database.
     *
     * @param int $couponId The ID of the coupon to be saved.
     * @param int $onMobile A flag indicating whether the coupon is available on mobile (e.g., 1 for true, 0 for false).
     * @return void
     * @throws Exception
     */
    public function saveOnMobile(int $couponId, int $onMobile): void
    {
        $data = [
            'coupon_id' => $couponId,
            'on_mobile' => $onMobile
        ];
        $connection = $this->resource->getConnection();

        try {
            $connection->insertOnDuplicate('salesrule_coupon_onmobile', $data);
        } catch (Exception $e) {
            throw new Exception($e->getMessage(), $e->getCode(), $e);
        }
    }
}
