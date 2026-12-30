<?php declare(strict_types=1);

namespace Tests\Unit\Traits\Arg\Basic;

use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Unit\Traits\BasicTraitsTestCase;
use Vanchisto\Data\Assertion\Assertion as A;
use Vanchisto\Data\Validation\Exceptions\ArgumentException;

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
    public function testArgIsArr(mixed $value, bool $isCorrect): void
    {
        $this->expectExceptionIfNot($isCorrect, ArgumentException::class);
        A::argIsArr($value);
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
    public function testArgIsArrLen(mixed $value, bool $isCorrect): void
    {
        $this->expectExceptionIfNot($isCorrect, ArgumentException::class);
        A::argIsArrLen($value);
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
    public function testArgIsEmptyArr(mixed $value, bool $isCorrect): void
    {
        $this->expectExceptionIfNot($isCorrect, ArgumentException::class);
        A::argIsEmptyArr($value);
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
    public function testArgIsArrSolo(mixed $value, bool $isCorrect): void
    {
        $this->expectExceptionIfNot($isCorrect, ArgumentException::class);
        A::argIsArrSolo($value);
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
    public function testArgIsArrPair(mixed $value, bool $isCorrect): void
    {
        $this->expectExceptionIfNot($isCorrect, ArgumentException::class);
        A::argIsArrPair($value);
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
    public function testArgIsArrTrio(mixed $value, bool $isCorrect): void
    {
        $this->expectExceptionIfNot($isCorrect, ArgumentException::class);
        A::argIsArrTrio($value);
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
    public function testArgIsArrQuad(mixed $value, bool $isCorrect): void
    {
        $this->expectExceptionIfNot($isCorrect, ArgumentException::class);
        A::argIsArrQuad($value);
    }
}
