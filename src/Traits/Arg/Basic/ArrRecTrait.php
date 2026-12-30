<?php declare(strict_types=1);

namespace Vanchisto\Data\Assertion\Traits\Arg\Basic;

use Vanchisto\Data\Assertion\Validation as V;

trait ArrRecTrait
{
    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert non-empty-array<non-empty-string, mixed> $value
     */
    public static function argIsArrRec(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRec($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert non-empty-array<non-empty-string, mixed> $value
     */
    public static function argIsArrRecLen(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecLen($value)) {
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
    public static function argIsEmptyArrRec(mixed $value, ?string $varName = null): void
    {
        if (!V::isEmptyArrRec($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{non-empty-string: mixed} $value
     */
    public static function argIsArrRecSolo(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecSolo($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{non-empty-string: mixed, non-empty-string: mixed} $value
     */
    public static function argIsArrRecPair(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecPair($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{non-empty-string: mixed, non-empty-string: mixed, non-empty-string: mixed} $value
     */
    public static function argIsArrRecTrio(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecTrio($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{non-empty-string: mixed, non-empty-string: mixed, non-empty-string: mixed, non-empty-string: mixed} $value
     */
    public static function argIsArrRecQuad(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecQuad($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }
}
