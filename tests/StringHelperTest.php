<?php

namespace App\Tests;

use PHPUnit\Framework\TestCase;
use App\StringHelper;

class StringHelperTest extends TestCase
{
    private $stringHelper;

    protected function setUp(): void
    {
        $this->stringHelper = new StringHelper();
    }

    public function testReverse()
    {
        $this->assertEquals("olleh", $this->stringHelper->reverse("hello"));
        $this->assertEquals("321", $this->stringHelper->reverse("123"));
        $this->assertEquals("", $this->stringHelper->reverse(""));
    }

    public function testToUpperCase()
    {
        $this->assertEquals("HELLO", $this->stringHelper->toUpperCase("hello"));
        $this->assertEquals("WORLD", $this->stringHelper->toUpperCase("WoRlD"));
    }

    public function testToLowerCase()
    {
        $this->assertEquals("hello", $this->stringHelper->toLowerCase("HELLO"));
        $this->assertEquals("world", $this->stringHelper->toLowerCase("WoRlD"));
    }

    public function testIsPalindrome()
    {
        $this->assertTrue($this->stringHelper->isPalindrome("racecar"));
        $this->assertTrue($this->stringHelper->isPalindrome("A man a plan a canal Panama"));
        $this->assertFalse($this->stringHelper->isPalindrome("hello"));
        $this->assertTrue($this->stringHelper->isPalindrome("madam"));
    }

    public function testWordCount()
    {
        $this->assertEquals(3, $this->stringHelper->wordCount("Hello world test"));
        $this->assertEquals(1, $this->stringHelper->wordCount("Hello"));
        $this->assertEquals(0, $this->stringHelper->wordCount(""));
    }
}

