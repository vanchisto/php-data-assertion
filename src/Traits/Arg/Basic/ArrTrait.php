<?php declare(strict_types=1);

namespace Vanchisto\Data\Assertion\Traits\Arg\Basic;

use Vanchisto\Data\Assertion\Validation as V;

trait ArrTrait
{
    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array<mixed> $value
     */
    public static function argIsArr(mixed $value, ?string $varName = null): void
    {
        if (!V::isArr($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert non-empty-array<mixed> $value
     */
    public static function argIsArrLen(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrLen($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{} $value
     */
    public static function argIsEmptyArr(mixed $value, ?string $varName = null): void
    {
        if (!V::isEmptyArr($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{mixed} $value
     */
    public static function argIsArrSolo(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrSolo($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{mixed, mixed} $value
     */
    public static function argIsArrPair(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrPair($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{mixed, mixed, mixed} $value
     */
    public static function argIsArrTrio(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrTrio($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{mixed, mixed, mixed, mixed} $value
     */
    public static function argIsArrQuad(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrQuad($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }
}
