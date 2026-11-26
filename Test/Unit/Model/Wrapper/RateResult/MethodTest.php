<?php

/**
 * Copyright © Owebia. All rights reserved.
 * See COPYING.txt for license details.
 */

declare(strict_types=1);

namespace Owebia\AdvancedShipping\Test\Unit\Model\Wrapper\RateResult;

use Owebia\AdvancedShipping\Model\Wrapper\RateResult\Method;
use Owebia\SharedPhpConfig\Test\Unit\Model\Evaluator\AbstractTestCase;
use PHPUnit\Framework\Attributes\AllowMockObjectsWithoutExpectations;

/**
 * Getters of a shipping method of the result: they read the data as an object while it is an array (fatal error),
 * and getTitle() returned true without a title
 */
#[AllowMockObjectsWithoutExpectations]
class MethodTest extends AbstractTestCase
{
    /**
     * @param array $data
     * @return Method
     */
    private function newMethod(array $data): Method
    {
        return new Method($this->parserContext->getWrapperContext(), $data);
    }

    public function testGetters(): void
    {
        $method = $this->newMethod([
            'id' => 'standard',
            'title' => 'Test',
            'enabled' => 0,
            'price' => '12.5',
            'description' => 'Test',
        ]);
        $this->assertSame('Test', $method->getTitle());
        $this->assertFalse($method->getEnabled());
        $this->assertSame(12.5, $method->getPrice());
        $this->assertSame('Test', $method->getDescription());
    }

    public function testDefaults(): void
    {
        $method = $this->newMethod(['id' => 'standard']);
        $this->assertNull($method->getTitle());
        $this->assertTrue($method->getEnabled());
        $this->assertNull($method->getPrice());
        $this->assertNull($method->getDescription());
    }

    public function testSettersThenGetters(): void
    {
        $method = $this->newMethod(['id' => 'standard'])
            ->setTitle('Test')
            ->setEnabled(true)
            ->setPrice(5)
            ->setDescription('Test');
        $this->assertSame('Test', $method->getTitle());
        $this->assertTrue($method->getEnabled());
        $this->assertSame(5.0, $method->getPrice());
        $this->assertSame('Test', $method->getDescription());
    }
}
