<?php declare(strict_types=1);

namespace Tests\Unit\Traits\Var\Basic;

use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Unit\Traits\BasicTraitsTestCase;
use Vanchisto\Data\Assertion\Assertion as A;
use Vanchisto\Data\Validation\Exceptions\VariableException;

class MiscTraitTest extends BasicTraitsTestCase
{
    /**
     * @return list<array{0: mixed, 1: bool}>
     */
    public static function isNullDataProvider(): array
    {
        return static::buildDataSet([
            null
        ]);
    }

    /**
     * @param mixed $value
     * @param bool $isCorrect
     * @return void
     */
    #[DataProvider('isNullDataProvider')]
    public function testVarIsNull(mixed $value, bool $isCorrect): void
    {
        $this->expectExceptionIfNot($isCorrect, VariableException::class);
        A::varIsNull($value);
    }

    /**
     * @return list<array{0: mixed, 1: bool}>
     */
    public static function isResDataProvider(): array
    {
        return static::buildDataSet([
            STDOUT
        ]);
    }

    /**
     * @param mixed $value
     * @param bool $isCorrect
     * @return void
     */
    #[DataProvider('isResDataProvider')]
    public function testVarIsRes(mixed $value, bool $isCorrect): void
    {
        $this->expectExceptionIfNot($isCorrect, VariableException::class);
        A::varIsRes($value);
    }
}
