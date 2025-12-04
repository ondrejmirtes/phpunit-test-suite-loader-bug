<?php

namespace App;

class FirstTest extends \PHPUnit\Framework\TestCase
{

    public static function dataProvide(): iterable
    {
        require_once __DIR__ . '/AnotherFile.php';
        return [['foo']];
    }

    #[\PHPUnit\Framework\Attributes\DataProvider('dataProvide')]
    public function testAssertSomethingAndLoadAllClasses(string $foo): void
    {
        self::assertTrue(true);
    }

}
