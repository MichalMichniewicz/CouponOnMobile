<?php

declare(strict_types=1);

namespace BigTeddies\CouponOnMobile\Model;

use BigTeddies\CouponOnMobile\Api\CouponOnMobileRepositoryInterface;
use BigTeddies\CouponOnMobile\Api\Data\CouponOnMobileInterface;
use BigTeddies\CouponOnMobile\Api\Data\ResponseInterface;
use BigTeddies\CouponOnMobile\Model\CouponMobileFactory;
use BigTeddies\CouponOnMobile\Model\Data\CouponOnMobile;
use BigTeddies\CouponOnMobile\Model\ResourceModel\CouponMobile as CouponOnMobileResource;
use BigTeddies\CouponOnMobile\Model\ResourceModel\CouponMobile\Collection;
use BigTeddies\CouponOnMobile\Model\ResourceModel\CouponMobile\CollectionFactory as CouponMobileCollectionFactory;
use Exception;
use Magento\Framework\Exception\InputException;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\SalesRule\Api\Data\CouponInterface;
use Magento\SalesRule\Model\CouponRepository;
use Magento\SalesRule\Model\RuleRepository;


class CouponOnMobileRepository implements CouponOnMobileRepositoryInterface
{
    /**
     * @param CouponMobileFactory $couponMobileFactory
     * @param CouponMobileCollectionFactory $couponMobileCollectionFactory
     * @param CouponOnMobileResource $resource
     * @param CouponRepository $couponRepository
     * @param RuleRepository $ruleRepository
     */
    public function __construct(
        private readonly CouponOnMobileInterface $couponOnMobileInterface,
        private readonly ResponseInterface $response,
        private readonly CouponMobileFactory $couponMobileFactory,
        private readonly CouponMobileCollectionFactory $couponMobileCollectionFactory,
        private readonly CouponOnMobileResource $resource,
        private readonly CouponInterface $couponInterface,
        private readonly CouponRepository $couponRepository,
        private readonly RuleRepository $ruleRepository
    ) {
    }

    /**
     * Retrieves a collection of all mobile coupons.
     *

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
     * @return CouponOnMobile|null The coupon matching the provided code, or null if no match is found.
     */
    public function getCouponByCode(string $code): ?CouponOnMobile
    {
        $collection = $this->getCouponCollection();
        $collection->addFieldToFilter('code', $code);

        /** @var Coupon|null $coupon */
        $coupon = $collection->getFirstItem()->getData();
        $coupon = $this->couponOnMobileInterface->setData($coupon);

        if (!$coupon->getId()) {
            return null;
        }

        return $coupon;
    }

    /**
     * @param CouponOnMobileInterface $data
     * @return ResponseInterface
     * @throws Exception
     */
    public function saveCoupon(CouponOnMobileInterface $data): ResponseInterface
    {
        try {
            $rule = $this->ruleRepository->getById($data->getRuleId());
            $rule->setCouponType('2');
            $rule->setIsActive(true);
            $this->ruleRepository->save($rule);
            $couponToSave = $this->couponInterface->setData($data->getData());
            $coupon = $this->couponRepository->save($couponToSave);
            $this->saveOnMobile((int) $coupon->getId(), 1);
        }
        catch (LocalizedException $e) {
            return $this->response->setSuccess(false)->setMessage($e->getMessage());
        }

        return $this->response->setSuccess(true)->setMessage('Coupon was saved');
    }

    /**
     * Deletes a coupon by its code if it exists and is mobile-compatible.
     *
     * @param string $code The unique code of the coupon to be deleted.
     * @return ResponseInterface
     * @throws LocalizedException
     * @throws NoSuchEntityException
     * @throws InputException
     */
    public function saveOnMobile(int $couponId, int $onMobile): void
    {
        $couponOnMobile = $this->couponMobileFactory->create();
        $this->resource->load($couponOnMobile, $couponId, 'coupon_id');
        $couponOnMobile->setData(
            [
                'on_mobile' => $onMobile,
                'coupon_id' => $couponId
            ]
        );

        try {
            $this->resource->save($couponOnMobile);
        } catch (Exception $e) {
            throw new Exception($e->getMessage(), $e->getCode(), $e);
        }
    }

    /**
     * Retrieves the base coupon collection with additional filtering and joins applied.
     *

     */
    private function getCouponCollection(): Collection
    {
        return $this->couponMobileCollectionFactory->create();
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
        $couponOnMobile = $this->couponMobileFactory->create();
        $this->resource->load($couponOnMobile, $couponId, 'coupon_id');
        $couponOnMobile->setData(
            [
                'on_mobile' => $onMobile,
                'coupon_id' => $couponId
            ]
        );

        try {
            $this->resource->save($couponOnMobile);
        } catch (Exception $e) {
            throw new Exception($e->getMessage(), $e->getCode(), $e);
        }
    }
}
