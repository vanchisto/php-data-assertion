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

class ObjTraitTest extends BasicTraitsTestCase
{
    /**
     * @return list<array{0: mixed, 1: bool}>
     */
    public static function isObjDataProvider(): array
    {
        return static::buildDataSet([
            static::getArrayObjectInstance(),
            static::getMyArrayObject1Instance(),
            static::getMyArrayObject2Instance()
        ]);
    }

    /**
     * @param mixed $value
     * @param bool $isCorrect
     * @return void
     */
    #[DataProvider('isObjDataProvider')]
    public function testVarIsObj(mixed $value, bool $isCorrect): void
    {
        $this->expectExceptionIfNot($isCorrect, VariableException::class);
        A::varIsObj($value);
    }

    /**
     * @return list<array{0: mixed, 1: bool}>
     */
    public static function isClsDataProvider(): array
    {
        return static::buildDataSet([
            ArrayObject::class,
            MyArrayObject1::class,
            MyArrayObject2::class
        ]);
    }

    /**
     * @param mixed $value
     * @param bool $isCorrect
     * @return void
     */
    #[DataProvider('isClsDataProvider')]
    public function testVarIsCls(mixed $value, bool $isCorrect): void
    {
        $this->expectExceptionIfNot($isCorrect, VariableException::class);
        A::varIsCls($value);
    }

    /**
     * @return list<array{0: mixed, 1: bool}>
     */
    public static function isIfcDataProvider(): array
    {
        return static::buildDataSet([
            ArrayAccess::class
        ]);
    }

    /**
     * @param mixed $value
     * @param bool $isCorrect
     * @return void
     */
    #[DataProvider('isIfcDataProvider')]
    public function testVarIsIfc(mixed $value, bool $isCorrect): void
    {
        $this->expectExceptionIfNot($isCorrect, VariableException::class);
        A::varIsIfc($value);
    }

    /**
     * @return list<array{0: mixed, 1: bool}>
     */
    public static function isObjOf1DataProvider(): array
    {
        return static::buildDataSet([
            static::getMyArrayObject1Instance(),
            static::getMyArrayObject2Instance()
        ]);
    }

    /**
     * @param mixed $value
     * @param bool $isCorrect
     * @return void
     */
    #[DataProvider('isObjOf1DataProvider')]
    public function testVarIsObjOf1(mixed $value, bool $isCorrect): void
    {
        $this->expectExceptionIfNot($isCorrect, VariableException::class);
        A::varIsObjOf($value, MyArrayObject1::class);
    }

    /**
     * @return list<array{0: mixed, 1: bool}>
     */
    public static function isObjOf2DataProvider(): array
    {
        return static::buildDataSet([
            static::getMyArrayObject2Instance()
        ]);
    }

    /**
     * @param mixed $value
     * @param bool $isCorrect
     * @return void
     */
    #[DataProvider('isObjOf2DataProvider')]
    public function testVarIsObjOf2(mixed $value, bool $isCorrect): void
    {
        $this->expectExceptionIfNot($isCorrect, VariableException::class);
        A::varIsObjOf($value, MyArrayObject2::class);
    }

    /**
     * @return list<array{0: mixed, 1: bool}>
     */
    public static function isClsOf1DataProvider(): array
    {
        return static::buildDataSet([
            MyArrayObject1::class,
            MyArrayObject2::class
        ]);
    }

    /**
     * @param mixed $value
     * @param bool $isCorrect
     * @return void
     */
    #[DataProvider('isClsOf1DataProvider')]
    public function testVarIsClsOf1(mixed $value, bool $isCorrect): void
    {
        $this->expectExceptionIfNot($isCorrect, VariableException::class);
        A::varIsClsOf($value, MyArrayObject1::class);
    }

    /**
     * @return list<array{0: mixed, 1: bool}>
     */
    public static function isClsOf2DataProvider(): array
    {
        return static::buildDataSet([
            MyArrayObject2::class
        ]);
    }

    /**
     * @param mixed $value
     * @param bool $isCorrect
     * @return void
     */
    #[DataProvider('isClsOf2DataProvider')]
    public function testVarIsClsOf2(mixed $value, bool $isCorrect): void
    {
        $this->expectExceptionIfNot($isCorrect, VariableException::class);
        A::varIsClsOf($value, MyArrayObject2::class);
    }
}
