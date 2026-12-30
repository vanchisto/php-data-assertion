<?php declare(strict_types=1);

namespace Tests\Unit\Traits\Var\Basic;

use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Unit\Traits\BasicTraitsTestCase;
use Vanchisto\Data\Assertion\Assertion as A;
use Vanchisto\Data\Validation\Exceptions\VariableException;

class ArrTraitTest extends BasicTraitsTestCase
{
    /**
     * @return list<array{0: mixed, 1: bool}>
     */
    public static function isArrDataProvider(): array
    {
        return static::buildDataSet([
            [null],
            ['STDOUT' => STDOUT],
            ['0' => false, '1' => true],
            ['a' => 0, 'b' => 1],
            [1 => 10, 10 => 100],
            [0.0, 1.0, -1.0],
            ['x' => '0.0', 'y' => '1.0', 'z' => '-1.0'],
            ['position', 'x' => 125, 'y' => 125],
            [null, false, -1.0, ['empty-string' => '']],
            ['STDOUT' => STDOUT, 'b' => 1, 'z' => '-1.0', 'empty-array' => []],
            ['type' => 'color', 255, 255, 255],
            ['' => ''],
            [''],
            []
        ]);
    }

    /**
     * @param mixed $value
     * @param bool $isCorrect
     * @return void
     */
    #[DataProvider('isArrDataProvider')]
    public function testVarIsArr(mixed $value, bool $isCorrect): void
    {
        $this->expectExceptionIfNot($isCorrect, VariableException::class);
        A::varIsArr($value);
    }

    /**
     * @return list<array{0: mixed, 1: bool}>
     */
    public static function isArrLenDataProvider(): array
    {
        return static::buildDataSet([
            [null],
            ['STDOUT' => STDOUT],
            ['0' => false, '1' => true],
            ['a' => 0, 'b' => 1],
            [1 => 10, 10 => 100],
            [0.0, 1.0, -1.0],
            ['x' => '0.0', 'y' => '1.0', 'z' => '-1.0'],
            ['position', 'x' => 125, 'y' => 125],
            [null, false, -1.0, ['empty-string' => '']],
            ['STDOUT' => STDOUT, 'b' => 1, 'z' => '-1.0', 'empty-array' => []],
            ['type' => 'color', 255, 255, 255],
            ['' => ''],
            ['']
        ]);
    }

    /**
     * @param mixed $value
     * @param bool $isCorrect
     * @return void
     */
    #[DataProvider('isArrLenDataProvider')]
    public function testVarIsArrLen(mixed $value, bool $isCorrect): void
    {
        $this->expectExceptionIfNot($isCorrect, VariableException::class);
        A::varIsArrLen($value);
    }

    /**
     * @return list<array{0: mixed, 1: bool}>
     */
    public static function isEmptyArrDataProvider(): array
    {
        return static::buildDataSet([
            []
        ]);
    }

    /**
     * @param mixed $value
     * @param bool $isCorrect
     * @return void
     */
    #[DataProvider('isEmptyArrDataProvider')]
    public function testVarIsEmptyArr(mixed $value, bool $isCorrect): void
    {
        $this->expectExceptionIfNot($isCorrect, VariableException::class);
        A::varIsEmptyArr($value);
    }

    /**
     * @return list<array{0: mixed, 1: bool}>
     */
    public static function isArrSoloDataProvider(): array
    {
        return static::buildDataSet([
            [null],
            ['STDOUT' => STDOUT],
            ['' => ''],
            ['']
        ]);
    }

    /**
     * @param mixed $value
     * @param bool $isCorrect
     * @return void
     */
    #[DataProvider('isArrSoloDataProvider')]
    public function testVarIsArrSolo(mixed $value, bool $isCorrect): void
    {
        $this->expectExceptionIfNot($isCorrect, VariableException::class);
        A::varIsArrSolo($value);
    }

    /**
     * @return list<array{0: mixed, 1: bool}>
     */
    public static function isArrPairDataProvider(): array
    {
        return static::buildDataSet([
            ['0' => false, '1' => true],
            ['a' => 0, 'b' => 1],
            [1 => 10, 10 => 100]
        ]);
    }

    /**
     * @param mixed $value
     * @param bool $isCorrect
     * @return void
     */
    #[DataProvider('isArrPairDataProvider')]
    public function testVarIsArrPair(mixed $value, bool $isCorrect): void
    {
        $this->expectExceptionIfNot($isCorrect, VariableException::class);
        A::varIsArrPair($value);
    }

    /**
     * @return list<array{0: mixed, 1: bool}>
     */
    public static function isArrTrioDataProvider(): array
    {
        return static::buildDataSet([
            [0.0, 1.0, -1.0],
            ['x' => '0.0', 'y' => '1.0', 'z' => '-1.0'],
            ['position', 'x' => 125, 'y' => 125]
        ]);
    }

    /**
     * @param mixed $value
     * @param bool $isCorrect
     * @return void
     */
    #[DataProvider('isArrTrioDataProvider')]
    public function testVarIsArrTrio(mixed $value, bool $isCorrect): void
    {
        $this->expectExceptionIfNot($isCorrect, VariableException::class);
        A::varIsArrTrio($value);
    }

    /**
     * @return list<array{0: mixed, 1: bool}>
     */
    public static function isArrQuadDataProvider(): array
    {
        return static::buildDataSet([
            [null, false, -1.0, ['empty-string' => '']],
            ['STDOUT' => STDOUT, 'b' => 1, 'z' => '-1.0', 'empty-array' => []],
            ['type' => 'color', 255, 255, 255]
        ]);
    }

    /**
     * @param mixed $value
     * @param bool $isCorrect
     * @return void
     */
    #[DataProvider('isArrQuadDataProvider')]
    public function testVarIsArrQuad(mixed $value, bool $isCorrect): void
    {
        $this->expectExceptionIfNot($isCorrect, VariableException::class);
        A::varIsArrQuad($value);
    }
}
