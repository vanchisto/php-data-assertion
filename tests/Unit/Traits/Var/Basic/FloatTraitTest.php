<?php declare(strict_types=1);

namespace Tests\Unit\Traits\Var\Basic;

use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Unit\Traits\BasicTraitsTestCase;
use Vanchisto\Data\Assertion\Assertion as A;
use Vanchisto\Data\Validation\Exceptions\VariableException;

class FloatTraitTest extends BasicTraitsTestCase
{
    /**
     * @return list<array{0: mixed, 1: bool}>
     */
    public static function isFloatDataProvider(): array
    {
        return static::buildDataSet([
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
    #[DataProvider('isFloatDataProvider')]
    public function testVarIsFloat(mixed $value, bool $isCorrect): void
    {
        $this->expectExceptionIfNot($isCorrect, VariableException::class);
        A::varIsFloat($value);
    }

    /**
     * @return list<array{0: mixed, 1: bool}>
     */
    public static function isUFloatDataProvider(): array
    {
        return static::buildDataSet([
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
    #[DataProvider('isUFloatDataProvider')]
    public function testVarIsUFloat(mixed $value, bool $isCorrect): void
    {
        $this->expectExceptionIfNot($isCorrect, VariableException::class);
        A::varIsUFloat($value);
    }

    /**
     * @return list<array{0: mixed, 1: bool}>
     */
    public static function isPosFloatDataProvider(): array
    {
        return static::buildDataSet([
            1.0,
            1000000.1
        ]);
    }

    /**
     * @param mixed $value
     * @param bool $isCorrect
     * @return void
     */
    #[DataProvider('isPosFloatDataProvider')]
    public function testVarIsPosFloat(mixed $value, bool $isCorrect): void
    {
        $this->expectExceptionIfNot($isCorrect, VariableException::class);
        A::varIsPosFloat($value);
    }

    /**
     * @return list<array{0: mixed, 1: bool}>
     */
    public static function isNegFloatDataProvider(): array
    {
        return static::buildDataSet([
            -1.0,
            -1000000.1
        ]);
    }

    /**
     * @param mixed $value
     * @param bool $isCorrect
     * @return void
     */
    #[DataProvider('isNegFloatDataProvider')]
    public function testVarIsNegFloat(mixed $value, bool $isCorrect): void
    {
        $this->expectExceptionIfNot($isCorrect, VariableException::class);
        A::varIsNegFloat($value);
    }
}
