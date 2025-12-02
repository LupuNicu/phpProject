<?php

namespace App\Tests;

use PHPUnit\Framework\TestCase;
use App\Calculator;

class CalculatorTest extends TestCase
{
    private $calculator;

    protected function setUp(): void
    {
        $this->calculator = new Calculator();
    }

    public function testAdd()
    {
        $this->assertEquals(5, $this->calculator->add(2, 3));
        $this->assertEquals(0, $this->calculator->add(-1, 1));
        $this->assertEquals(10.5, $this->calculator->add(5.2, 5.3));
    }

    public function testSubtract()
    {
        $this->assertEquals(1, $this->calculator->subtract(3, 2));
        $this->assertEquals(-2, $this->calculator->subtract(1, 3));
        $this->assertEquals(0, $this->calculator->subtract(5, 5));
    }

    public function testMultiply()
    {
        $this->assertEquals(6, $this->calculator->multiply(2, 3));
        $this->assertEquals(0, $this->calculator->multiply(5, 0));
        $this->assertEquals(-6, $this->calculator->multiply(2, -3));
    }

    public function testDivide()
    {
        $this->assertEquals(2, $this->calculator->divide(6, 3));
        $this->assertEquals(2.5, $this->calculator->divide(5, 2));
    }

    public function testDivideByZero()
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage("Diviziunea la zero nu este permisă");
        $this->calculator->divide(10, 0);
    }

    public function testPower()
    {
        $this->assertEquals(8, $this->calculator->power(2, 3));
        $this->assertEquals(1, $this->calculator->power(5, 0));
        $this->assertEquals(25, $this->calculator->power(5, 2));
    }
}

