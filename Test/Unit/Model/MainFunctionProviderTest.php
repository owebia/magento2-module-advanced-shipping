<?php

/**
 * Copyright © Owebia. All rights reserved.
 * See COPYING.txt for license details.
 */

declare(strict_types=1);

namespace Owebia\AdvancedShipping\Test\Unit\Model;

use Magento\Framework\DataObject;
use Owebia\AdvancedShipping\Model\MainFunctionProvider;
use Owebia\AdvancedShipping\Model\Wrapper\RateResult\Error;
use Owebia\AdvancedShipping\Model\Wrapper\RateResult\Method;
use Owebia\SharedPhpConfig\Model\FunctionProvider\NativePhpFunctionProvider;
use Owebia\SharedPhpConfig\Model\Wrapper\SourceWrapper;
use Owebia\SharedPhpConfig\Model\WrapperContext;
use Owebia\SharedPhpConfig\Test\Unit\Model\Evaluator\AbstractTestCase;
use PHPUnit\Framework\Attributes\AllowMockObjectsWithoutExpectations;

/**
 * Functions addMethod, getMethods and addError, as merchants use them in their configurations:
 * a method reused by another one, an error when no method is available, methods refused
 */
#[AllowMockObjectsWithoutExpectations]
class MainFunctionProviderTest extends AbstractTestCase
{
    /**
     * @var MainFunctionProvider
     */
    private MainFunctionProvider $provider;

    /**
     * @param string $configuration
     * @param array $request Data of the rate request
     * @return $this
     */
    private function parseWithMethods(string $configuration, array $request = []): self
    {
        $this->init();
        $wrapperContext = $this->parserContext->getWrapperContext();
        // The wrappers of the results are created as they are, the object manager of the harness only makes
        // generic wrappers
        $this->provider = new class ($wrapperContext) extends MainFunctionProvider {
            /**
             * @var WrapperContext
             */
            private WrapperContext $testWrapperContext;

            public function __construct(WrapperContext $wrapperContext)
            {
                $this->testWrapperContext = $wrapperContext;
            }

            protected function createWrapper(string $type, array $arguments)
            {
                return new $type($this->testWrapperContext, $arguments['data'] ?? null);
            }
        };
        $pool = $this->parserContext->getFunctionProviderPool();
        $pool->add(new NativePhpFunctionProvider(), 'native');
        $pool->add($this->provider, 'main');
        $this->parserContext->getRegistry()->register(
            'request',
            new SourceWrapper($wrapperContext, new DataObject($request))
        );
        $this->append($configuration);
        return $this;
    }

    /**
     * Methods of the result, by id
     *
     * @return Method[]
     */
    private function getResultMethods(): array
    {
        return array_filter($this->provider->getParsingResult(), fn($item) => $item instanceof Method);
    }

    /**
     * @return Error[]
     */
    private function getResultErrors(): array
    {
        return array_values(
            array_filter($this->provider->getParsingResult(), fn($item) => $item instanceof Error)
        );
    }

    /**
     * Price and availability of a method computed from another one
     */
    public function testMethodReusedByAnother()
    {
        $configuration = <<<'CONFIG'
            $standard = addMethod("standard", [
                "title" => "Test",
                "enabled" => $request->package_value < 1000,
                "price" => 10,
            ]);
            addMethod("express", [
                "title" => "Test",
                "enabled" => $standard->enabled && $request->package_weight < 10,
                "price" => $standard->price + 5,
            ]);
            CONFIG;

        $methods = $this->parseWithMethods($configuration, ['package_value' => 100, 'package_weight' => 2])
            ->getResultMethods();
        $this->assertSame(['standard', 'express'], array_keys($methods));
        $this->assertTrue($methods['express']->enabled);
        $this->assertSame(15, $methods['express']->price);
        $this->assertSame('express', $methods['express']->id);

        $methods = $this->parseWithMethods($configuration, ['package_value' => 2000, 'package_weight' => 2])
            ->getResultMethods();
        $this->assertFalse($methods['standard']->enabled);
        $this->assertFalse($methods['express']->enabled);
    }

    /**
     * An error when no method is available
     */
    public function testErrorWhenNoMethodIsEnabled()
    {
        $configuration = <<<'CONFIG'
            addMethod("standard", [
                "title" => "Test",
                "enabled" => $request->dest_country_id == "FR",
                "price" => 5,
            ]);
            $a = count(getMethods());
            if (count(getMethods(true)) == 0) {
                addError("Test");
            }
            CONFIG;

        $this->parseWithMethods($configuration, ['dest_country_id' => 'FR'])
            ->assertVariableSame('$a', 1);
        $this->assertSame([], $this->getResultErrors());

        $this->parseWithMethods($configuration, ['dest_country_id' => 'DE']);
        $errors = $this->getResultErrors();
        $this->assertCount(1, $errors);
        $this->assertSame('Test', $errors[0]->error);
    }

    /**
     * Methods filtered by an anonymous function or by their code
     */
    public function testGetMethodsFilters()
    {
        $this->parseWithMethods(
            <<<'CONFIG'
                addMethod("standard", ["title" => "Test", "price" => 5]);
                addMethod("express", ["title" => "Test", "price" => 12]);
                $a = count(getMethods(function ($method) { return $method->price > 10; }));
                $b = count(getMethods("express"));
                $c = count(getMethods("unknown"));
                CONFIG
        )
            ->assertVariableSame('$a', 1)
            ->assertVariableSame('$b', 1)
            ->assertVariableSame('$c', 0);
    }

    /**
     * A free method (price 0) is kept, a method without price is refused and does not stop the next ones
     */
    public function testPrices()
    {
        $methods = $this->parseWithMethods(
            <<<'CONFIG'
                addMethod("free", ["title" => "Test", "price" => 0]);
                addMethod("no_price", ["title" => "Test", "enabled" => false]);
                addMethod("standard", ["title" => "Test", "price" => 4.9]);
                CONFIG
        )
            ->getResultMethods();
        $this->assertSame(['free', 'standard'], array_keys($methods));
        $this->assertSame(0, $methods['free']->price);
        $this->assertTrue($methods['free']->enabled);
    }

    /**
     * A price that may be missing (destination not served): the method is disabled with a numeric price
     */
    public function testMethodDisabledWhenNoPriceFound()
    {
        $configuration = <<<'CONFIG'
            $price = null;
            if ($request->dest_country_id == "FR") {
                $price = 6;
            }
            addMethod("standard", [
                "title" => "Test",
                "enabled" => $price !== null,
                "price" => $price + 0,
            ]);
            CONFIG;

        $methods = $this->parseWithMethods($configuration, ['dest_country_id' => 'FR'])->getResultMethods();
        $this->assertTrue($methods['standard']->enabled);
        $this->assertSame(6, $methods['standard']->price);

        $methods = $this->parseWithMethods($configuration, ['dest_country_id' => 'BE'])->getResultMethods();
        $this->assertFalse($methods['standard']->enabled);
    }

    /**
     * A method code used twice: the first method is kept
     */
    public function testDuplicateMethodCode()
    {
        $methods = $this->parseWithMethods(
            <<<'CONFIG'
                addMethod("standard", ["title" => "Test A", "price" => 5]);
                addMethod("standard", ["title" => "Test B", "price" => 6]);
                addMethod("express", ["title" => "Test", "price" => 10]);
                CONFIG
        )
            ->getResultMethods();
        $this->assertSame(['standard', 'express'], array_keys($methods));
        $this->assertSame('Test A', $methods['standard']->title);
    }

    /**
     * Invalid method codes are refused
     */
    public function testInvalidMethodCode()
    {
        $methods = $this->parseWithMethods(
            <<<'CONFIG'
                addMethod("Standard-1", ["title" => "Test", "price" => 5]);
                addMethod("standard_1", ["title" => "Test", "price" => 5]);
                CONFIG
        )
            ->getResultMethods();
        $this->assertSame(['standard_1'], array_keys($methods));
    }

    /**
     * The method returned by addMethod can be changed afterwards
     */
    public function testMethodChangedAfterwards()
    {
        $methods = $this->parseWithMethods(
            <<<'CONFIG'
                $standard = addMethod("standard", ["title" => "Test", "price" => 5]);
                if ($request->package_weight > 30) {
                    $standard->setEnabled(false);
                }
                $standard->setPrice($standard->price * 2);
                $standard->setTitle("Test " . $standard->price);
                CONFIG,
            ['package_weight' => 40]
        )
            ->getResultMethods();
        $this->assertFalse($methods['standard']->enabled);
        $this->assertSame(10.0, $methods['standard']->price);
        $this->assertSame('Test 10', $methods['standard']->title);
    }
}
