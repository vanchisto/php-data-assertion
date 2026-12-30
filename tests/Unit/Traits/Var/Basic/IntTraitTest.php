<?php declare(strict_types=1);

namespace Tests\Unit\Traits\Var\Basic;

use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Unit\Traits\BasicTraitsTestCase;
use Vanchisto\Data\Assertion\Assertion as A;
use Vanchisto\Data\Validation\Exceptions\VariableException;

class IntTraitTest extends BasicTraitsTestCase
{
    /**
     * @return list<array{0: mixed, 1: bool}>
     */
    public static function isIntDataProvider(): array
    {
        return static::buildDataSet([
            0,
            1,
            1000000,
            -1,
            -1000000
        ]);
    }

    /**
     * @param mixed $value
     * @param bool $isCorrect
     * @return void
     */
    #[DataProvider('isIntDataProvider')]
    public function testVarIsInt(mixed $value, bool $isCorrect): void
    {
        $this->expectExceptionIfNot($isCorrect, VariableException::class);
        A::varIsInt($value);
    }

    /**
     * @return list<array{0: mixed, 1: bool}>
     */
    public static function isUIntDataProvider(): array
    {
        return static::buildDataSet([
            0,
            1,
            1000000
        ]);
    }

    /**
     * @param mixed $value
     * @param bool $isCorrect
     * @return void
     */
    #[DataProvider('isUIntDataProvider')]
    public function testVarIsUInt(mixed $value, bool $isCorrect): void
    {
        $this->expectExceptionIfNot($isCorrect, VariableException::class);
        A::varIsUInt($value);
    }

    /**
     * @return list<array{0: mixed, 1: bool}>
     */
    public static function isPosIntDataProvider(): array
    {
        return static::buildDataSet([
            1,
            1000000
        ]);
    }

    /**
     * @param mixed $value
     * @param bool $isCorrect
     * @return void
     */
    #[DataProvider('isPosIntDataProvider')]
    public function testVarIsPosInt(mixed $value, bool $isCorrect): void
    {
        $this->expectExceptionIfNot($isCorrect, VariableException::class);
        A::varIsPosInt($value);
    }

    /**
     * @return list<array{0: mixed, 1: bool}>
     */
    public static function isNegIntDataProvider(): array
    {
        return static::buildDataSet([
            -1,
            -1000000
        ]);
    }

    /**
     * @param mixed $value
     * @param bool $isCorrect
     * @return void
     */
    #[DataProvider('isNegIntDataProvider')]
    public function testVarIsNegInt(mixed $value, bool $isCorrect): void
    {
        $this->expectExceptionIfNot($isCorrect, VariableException::class);
        A::varIsNegInt($value);
    }

    /**
     * @return list<array{0: mixed, 1: bool}>
     */
    public static function isIntIdDataProvider(): array
    {
        return static::buildDataSet([
            1,
            1000000
        ]);
    }

    /**
     * @param mixed $value
     * @param bool $isCorrect
     * @return void
     */
    #[DataProvider('isIntIdDataProvider')]
    public function testVarIsIntId(mixed $value, bool $isCorrect): void
    {
        $this->expectExceptionIfNot($isCorrect, VariableException::class);
        A::varIsIntId($value);
    }
}
