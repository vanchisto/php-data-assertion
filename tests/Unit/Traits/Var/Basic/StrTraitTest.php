<?php declare(strict_types=1);

namespace Tests\Unit\Traits\Var\Basic;

use ArrayAccess;
use ArrayObject;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Samples\MyArrayObject1;
use Tests\Samples\MyArrayObject2;
use Tests\Unit\Traits\BasicTraitsTestCase;
use Vanchisto\Data\Assertion\Assertion as A;
use Vanchisto\Data\Validation\Exceptions\VariableException;

class StrTraitTest extends BasicTraitsTestCase
{
    /**
     * @return list<array{0: mixed, 1: bool}>
     */
    public static function isStrDataProvider(): array
    {
        return static::buildDataSet([
            'true',
            'false',
            '0',
            '1',
            '-1',
            '0.0',
            '1.0',
            '-1.0',
            '',
            ArrayObject::class,
            MyArrayObject1::class,
            MyArrayObject2::class,
            ArrayAccess::class
        ]);
    }

    /**
     * @param mixed $value
     * @param bool $isCorrect
     * @return void
     */
    #[DataProvider('isStrDataProvider')]
    public function testVarIsStr(mixed $value, bool $isCorrect): void
    {
        $this->expectExceptionIfNot($isCorrect, VariableException::class);
        A::varIsStr($value);
    }

    /**
     * @return list<array{0: mixed, 1: bool}>
     */
    public static function isStrLenDataProvider(): array
    {
        return static::buildDataSet([
            'true',
            'false',
            '0',
            '1',
            '-1',
            '0.0',
            '1.0',
            '-1.0',
            ArrayObject::class,
            MyArrayObject1::class,
            MyArrayObject2::class,
            ArrayAccess::class
        ]);
    }

    /**
     * @param mixed $value
     * @param bool $isCorrect
     * @return void
     */
    #[DataProvider('isStrLenDataProvider')]
    public function testVarIsStrLen(mixed $value, bool $isCorrect): void
    {
        $this->expectExceptionIfNot($isCorrect, VariableException::class);
        A::varIsStrLen($value);
    }

    /**
     * @return list<array{0: mixed, 1: bool}>
     */
    public static function isEmptyStrDataProvider(): array
    {
        return static::buildDataSet([
            ''
        ]);
    }

    /**
     * @param mixed $value
     * @param bool $isCorrect
     * @return void
     */
    #[DataProvider('isEmptyStrDataProvider')]
    public function testVarIsEmptyStr(mixed $value, bool $isCorrect): void
    {
        $this->expectExceptionIfNot($isCorrect, VariableException::class);
        A::varIsEmptyStr($value);
    }
}
