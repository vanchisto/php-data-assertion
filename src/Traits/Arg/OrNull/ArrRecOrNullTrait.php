<?php declare(strict_types=1);

namespace Vanchisto\Data\Assertion\Traits\Arg\OrNull;

use Vanchisto\Data\Assertion\Validation as V;

trait ArrRecOrNullTrait
{
    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert non-empty-array<non-empty-string, mixed>|null $value
     */
    public static function argIsArrRecOrNull(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecOrNull($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert non-empty-array<non-empty-string, mixed>|null $value
     */
    public static function argIsArrRecLenOrNull(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecLenOrNull($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{}|null $value
     */
    public static function argIsEmptyArrRecOrNull(mixed $value, ?string $varName = null): void
    {
        if (!V::isEmptyArrRecOrNull($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{non-empty-string: mixed}|null $value
     */
    public static function argIsArrRecSoloOrNull(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecSoloOrNull($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{non-empty-string: mixed, non-empty-string: mixed}|null $value
     */
    public static function argIsArrRecPairOrNull(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecPairOrNull($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{non-empty-string: mixed, non-empty-string: mixed, non-empty-string: mixed}|null $value
     */
    public static function argIsArrRecTrioOrNull(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecTrioOrNull($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{non-empty-string: mixed, non-empty-string: mixed, non-empty-string: mixed, non-empty-string: mixed}|null $value
     */
    public static function argIsArrRecQuadOrNull(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecQuadOrNull($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }
}
