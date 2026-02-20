<?php

declare(strict_types=1);

namespace BigTeddies\CouponOnMobile\Test\Unit\Model;

use BigTeddies\CouponOnMobile\Api\Data\ResponseInterface;
use BigTeddies\CouponOnMobile\Model\CouponManagement;
use BigTeddies\CouponOnMobile\Model\CouponOnMobileRepository;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\SalesRule\Api\Data\CouponInterface;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\TestCase;

class CouponManagementTest extends TestCase
{
    /** @var CouponOnMobileRepository */
    private CouponOnMobileRepository $couponOnMobileRepositoryMock;

    /** @var ResponseInterface */
    private ResponseInterface $responseMock;

    private CouponManagement $couponManagement;

    protected function setUp(): void
    {
        $this->couponOnMobileRepositoryMock = $this->createMock(CouponOnMobileRepository::class);

        $this->responseMock = $this->createMock(ResponseInterface::class);

        $this->couponManagement = new CouponManagement(
            $this->couponOnMobileRepositoryMock,
            $this->responseMock
        );
    }

    /**
     * @throws Exception
     */
    public function testAddCoupon(): void
    {
        $couponMock = $this->createMock(CouponInterface::class);

        $repositoryReturn = [
            'message' => 'Coupon was saved',
            'success' => true
        ];

        $this->couponOnMobileRepositoryMock->expects($this->once())
            ->method('saveCoupon')
            ->with($couponMock)
            ->willReturn($repositoryReturn);

        $this->responseMock->expects($this->once())
            ->method('setSuccess')
            ->with($repositoryReturn['success'])
            ->willReturnSelf();
        $this->responseMock->expects($this->once())
            ->method('setMessage')
            ->with($repositoryReturn['message'])
            ->willReturnSelf();

        $result = $this->couponManagement->addCoupon($couponMock);

        $this->assertInstanceOf(ResponseInterface::class, $result);
    }

    public function testRemoveCoupon(): void
    {
        $couponCode = 'EXAMPLE123';

        $repositoryReturn = [
            'message' => 'Coupon was delete',
            'success' => true
        ];

        $this->couponOnMobileRepositoryMock->expects($this->once())
            ->method('deleteCoupon')
            ->with($couponCode)
            ->willReturn($repositoryReturn);

        $this->responseMock->expects($this->once())
            ->method('setSuccess')
            ->with($repositoryReturn['success'])
            ->willReturnSelf();
        $this->responseMock->expects($this->once())
            ->method('setMessage')
            ->with($repositoryReturn['message'])
            ->willReturnSelf();

        $result = $this->couponManagement->removeCoupon($couponCode);

        $this->assertInstanceOf(ResponseInterface::class, $result);
    }

    /**
     * Tests if the removeCoupon method throws a LocalizedException when an invalid coupon code is provided.
     *
     * @return void
     * @throws LocalizedException
     * @throws NoSuchEntityException
     */
    public function testRemoveCouponThrowsException(): void
    {
        $this->expectException(LocalizedException::class);

        $this->couponOnMobileRepositoryMock->method('deleteCoupon')
            ->willThrowException(new LocalizedException(__('Error exist.')));

        $this->couponManagement->removeCoupon('invalid_code');
    }

}
