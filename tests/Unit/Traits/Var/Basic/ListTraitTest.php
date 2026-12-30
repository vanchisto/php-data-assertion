<?php declare(strict_types=1);

namespace Tests\Unit\Traits\Var\Basic;

use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Unit\Traits\BasicTraitsTestCase;
use Vanchisto\Data\Assertion\Assertion as A;
use Vanchisto\Data\Validation\Exceptions\VariableException;

class ListTraitTest extends BasicTraitsTestCase
{
    /**
     * @return list<array{0: mixed, 1: bool}>
     */
    public static function isListDataProvider(): array
    {
        return static::buildDataSet([
            [null],
            ['0' => false, '1' => true],
            [0.0, 1.0, -1.0],
            [null, false, -1.0, ['empty-string' => '']],
            [''],
            []
        ]);
    }

    /**
     * @param mixed $value
     * @param bool $isCorrect
     * @return void
     */
    #[DataProvider('isListDataProvider')]
    public function testVarIsList(mixed $value, bool $isCorrect): void
    {
        $this->expectExceptionIfNot($isCorrect, VariableException::class);
        A::varIsList($value);
    }

    /**
     * @return list<array{0: mixed, 1: bool}>
     */
    public static function isListLenDataProvider(): array
    {
        return static::buildDataSet([
            [null],
            ['0' => false, '1' => true],
            [0.0, 1.0, -1.0],
            [null, false, -1.0, ['empty-string' => '']],
            ['']
        ]);
    }

    /**
     * @param mixed $value
     * @param bool $isCorrect
     * @return void
     */
    #[DataProvider('isListLenDataProvider')]
    public function testVarIsListLen(mixed $value, bool $isCorrect): void
    {
        $this->expectExceptionIfNot($isCorrect, VariableException::class);
        A::varIsListLen($value);
    }

    /**
     * @return list<array{0: mixed, 1: bool}>
     */
    public static function isEmptyListDataProvider(): array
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
    #[DataProvider('isEmptyListDataProvider')]
    public function testVarIsEmptyList(mixed $value, bool $isCorrect): void
    {
        $this->expectExceptionIfNot($isCorrect, VariableException::class);
        A::varIsEmptyList($value);
    }

    /**
     * @return list<array{0: mixed, 1: bool}>
     */
    public static function isListSoloDataProvider(): array
    {
        return static::buildDataSet([
            [null],
            ['']
        ]);
    }

    /**
     * @param mixed $value
     * @param bool $isCorrect
     * @return void
     */
    #[DataProvider('isListSoloDataProvider')]
    public function testVarIsListSolo(mixed $value, bool $isCorrect): void
    {
        $this->expectExceptionIfNot($isCorrect, VariableException::class);
        A::varIsListSolo($value);
    }

    /**
     * @return list<array{0: mixed, 1: bool}>
     */
    public static function isListPairDataProvider(): array
    {
        return static::buildDataSet([
            ['0' => false, '1' => true]
        ]);
    }

    /**
     * @param mixed $value
     * @param bool $isCorrect
     * @return void
     */
    #[DataProvider('isListPairDataProvider')]
    public function testVarIsListPair(mixed $value, bool $isCorrect): void
    {
        $this->expectExceptionIfNot($isCorrect, VariableException::class);
        A::varIsListPair($value);
    }

    /**
     * @return list<array{0: mixed, 1: bool}>
     */
    public static function isListTrioDataProvider(): array
    {
        return static::buildDataSet([
            [0.0, 1.0, -1.0]
        ]);
    }

    /**
     * @param mixed $value
     * @param bool $isCorrect
     * @return void
     */
    #[DataProvider('isListTrioDataProvider')]
    public function testVarIsListTrio(mixed $value, bool $isCorrect): void
    {
        $this->expectExceptionIfNot($isCorrect, VariableException::class);
        A::varIsListTrio($value);
    }

    /**
     * @return list<array{0: mixed, 1: bool}>
     */
    public static function isListQuadDataProvider(): array
    {
        return static::buildDataSet([
            [null, false, -1.0, ['empty-string' => '']]
        ]);
    }

    /**
     * @param mixed $value
     * @param bool $isCorrect
     * @return void
     */
    #[DataProvider('isListQuadDataProvider')]
    public function testVarIsListQuad(mixed $value, bool $isCorrect): void
    {
        $this->expectExceptionIfNot($isCorrect, VariableException::class);
        A::varIsListQuad($value);
    }
}
