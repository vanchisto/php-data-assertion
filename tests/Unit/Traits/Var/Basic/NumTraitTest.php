<?php declare(strict_types=1);

namespace Tests\Unit\Traits\Var\Basic;

use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Unit\Traits\BasicTraitsTestCase;
use Vanchisto\Data\Assertion\Assertion as A;
use Vanchisto\Data\Validation\Exceptions\VariableException;

class NumTraitTest extends BasicTraitsTestCase
{
    /**
     * @return list<array{0: mixed, 1: bool}>
     */
    public static function isNumDataProvider(): array
    {
        return static::buildDataSet([
            0,
            1,
            1000000,
            -1,
            -1000000,
            0.0,
            1.0,
            1000000.1,
            -1.0,
            -1000000.1
        ]);
    }

    /**
     * @param mixed $value
     * @param bool $isCorrect
     * @return void
     */
    #[DataProvider('isNumDataProvider')]
    public function testVarIsNum(mixed $value, bool $isCorrect): void
    {
        $this->expectExceptionIfNot($isCorrect, VariableException::class);
        A::varIsNum($value);
    }

    /**
     * @return list<array{0: mixed, 1: bool}>
     */
    public static function isUNumDataProvider(): array
    {
        return static::buildDataSet([
            0,
            1,
            1000000,
            0.0,
            1.0,
            1000000.1
        ]);
    }

    /**
     * @param mixed $value
     * @param bool $isCorrect
     * @return void
     */
    #[DataProvider('isUNumDataProvider')]
    public function testVarIsUNum(mixed $value, bool $isCorrect): void
    {
        $this->expectExceptionIfNot($isCorrect, VariableException::class);
        A::varIsUNum($value);
    }

    /**
     * @return list<array{0: mixed, 1: bool}>
     */
    public static function isPosNumDataProvider(): array
    {
        return static::buildDataSet([
            1,
            1000000,
            1.0,
            1000000.1
        ]);
    }

    /**
     * @param mixed $value
     * @param bool $isCorrect
     * @return void
     */
    #[DataProvider('isPosNumDataProvider')]
    public function testVarIsPosNum(mixed $value, bool $isCorrect): void
    {
        $this->expectExceptionIfNot($isCorrect, VariableException::class);
        A::varIsPosNum($value);
    }

    /**
     * @return list<array{0: mixed, 1: bool}>
     */
    public static function isNegNumDataProvider(): array
    {
        return static::buildDataSet([
            -1,
            -1000000,
            -1.0,
            -1000000.1
        ]);
    }

    /**
     * @param mixed $value
     * @param bool $isCorrect
     * @return void
     */
    #[DataProvider('isNegNumDataProvider')]
    public function testVarIsNegNum(mixed $value, bool $isCorrect): void
    {
        $this->expectExceptionIfNot($isCorrect, VariableException::class);
        A::varIsNegNum($value);
    }
}
