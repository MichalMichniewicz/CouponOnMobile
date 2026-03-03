<?php

declare(strict_types=1);

namespace BigTeddies\CouponOnMobile\Plugin;

use BigTeddies\CouponOnMobile\Api\Data\DeviceInterface;
use BigTeddies\CouponOnMobile\Model\CouponOnMobileRepository;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\GraphQl\Config\Element\Field;
use Magento\Framework\GraphQl\Exception\GraphQlInputException;
use Magento\Framework\GraphQl\Schema\Type\ResolveInfo;
use Magento\QuoteGraphQl\Model\Resolver\ApplyCouponToCart;

class ApplyCouponToCartOnMobile
{
    public function __construct(
        private readonly CouponOnMobileRepository $couponOnMobileRepository,
        private readonly RequestInterface $request
    ) {
    }

    /**
     * Validates the input coupon code during a GraphQL request and ensures it meets specific conditions.
     *
     * @param ApplyCouponToCart $subject The instance of the class that modifies the resolve behavior.
     * @param Field $field The GraphQL field being resolved.
     * @param mixed $context The execution context of the GraphQL operation.
     * @param ResolveInfo $info Metadata for the query being resolved.
     * @param array|null $value The value data passed to the field, if any.
     * @param array|null $args Arguments provided with the GraphQL request.
     *
     * @return void
     *
     * @throws GraphQlInputException If the coupon code is missing, invalid, or restricted by usage conditions.
     */
    public function beforeResolve(
        ApplyCouponToCart $subject,
        Field $field,
        $context,
        ResolveInfo $info,
        ?array $value = null,
        ?array $args = null
    ) : void
    {
        if (empty($args['input']['coupon_code'])) {
            throw new GraphQlInputException(__('Required parameter "coupon_code" is missing'));
        }

        $coupon = $this->couponOnMobileRepository->getCouponByCode($args['input']['coupon_code']);

        if (!$coupon) {
            throw new GraphQlInputException(__('Coupon not found'));
        }

        if (
            $coupon->getOnMobile()
            && $this->request->getHeader(DeviceInterface::HEADER_NAME) !== DeviceInterface::HEADER_VALUE_MOBILE
        ) {
            throw new GraphQlInputException(__('Coupon can not be used on mobile device.'));
        }
    }
}
