<?php

/**
 * Copyright © Owebia. All rights reserved.
 * See COPYING.txt for license details.
 */

declare(strict_types=1);

namespace Owebia\AdvancedShipping\Test\Unit\Model;

use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Quote\Model\Quote\Address\RateResult\ErrorFactory as RateErrorFactory;
use Magento\Shipping\Model\Tracking\Result as TrackingResult;
use Magento\Shipping\Model\Tracking\Result\Status;
use Magento\Shipping\Model\Tracking\Result\StatusFactory;
use Magento\Shipping\Model\Tracking\ResultFactory as TrackingResultFactory;
use Owebia\AdvancedShipping\Model\Carrier;
use Owebia\AdvancedShipping\Model\CarrierContext;
use PHPUnit\Framework\Attributes\AllowMockObjectsWithoutExpectations;
use PHPUnit\Framework\TestCase;
use Psr\Log\LoggerInterface;

/**
 * Tracking of a carrier: its own code, title and tracking URL, also for a carrier made by Unlimited Carriers (one
 * class for owsh1, owsh2…)
 */
#[AllowMockObjectsWithoutExpectations]
class CarrierTest extends TestCase
{
    /** Settings of the store, by path */
    private const CONFIG = [
        'carriers/owsh1/title' => 'Advanced Shipping',
        'carriers/owsh1/tracking_url' => 'https://track.example.com/owsh1/{{trackingNumber}}',
        'carriers/owsh2/title' => 'Express Unlimited',
        'carriers/owsh2/tracking_url' => 'https://track.example.com/express/{{trackingNumber}}',
    ];

    private function newCarrier(string $code): Carrier
    {
        $scopeConfig = $this->createMock(ScopeConfigInterface::class);
        $scopeConfig->method('getValue')->willReturnCallback(fn (string $path) => self::CONFIG[$path] ?? null);
        $trackFactory = $this->createMock(TrackingResultFactory::class);
        $trackFactory->method('create')->willReturnCallback(fn () => new TrackingResult());
        $statusFactory = $this->createMock(StatusFactory::class);
        $statusFactory->method('create')->willReturnCallback(
            fn () => $this->getMockBuilder(Status::class)->disableOriginalConstructor()->onlyMethods([])->getMock()
        );

        $context = $this->createMock(CarrierContext::class);
        $context->method('getScopeConfig')->willReturn($scopeConfig);
        $context->method('getRateErrorFactory')->willReturn($this->createMock(RateErrorFactory::class));
        $context->method('getLogger')->willReturn($this->createMock(LoggerInterface::class));
        $context->method('getTrackFactory')->willReturn($trackFactory);
        $context->method('getTrackStatusFactory')->willReturn($statusFactory);

        $carrier = new Carrier($context);
        // As the carrier factory does
        $carrier->setId($code);
        return $carrier;
    }

    public function testTrackingOfTheMainCarrier(): void
    {
        $status = $this->newCarrier('owsh1')->getTrackingInfo('TRK-0001');

        $this->assertSame('owsh1', $status->getCarrier());
        $this->assertSame('Advanced Shipping', $status->getCarrierTitle());
        $this->assertSame('https://track.example.com/owsh1/TRK-0001', $status->getUrl());
    }

    public function testTrackingOfACarrierOfUnlimitedCarriersHasItsOwnCode(): void
    {
        $status = $this->newCarrier('owsh2')->getTrackingInfo('TRK-0002');

        $this->assertSame('owsh2', $status->getCarrier(), 'not owsh1');
        $this->assertSame('TRK-0002', $status->getTracking());
        $this->assertSame('Express Unlimited', $status->getCarrierTitle());
        $this->assertSame('https://track.example.com/express/TRK-0002', $status->getUrl());
    }
}
