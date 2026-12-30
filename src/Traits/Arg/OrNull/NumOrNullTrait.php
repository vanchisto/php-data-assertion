<?php declare(strict_types=1);

namespace Vanchisto\Data\Assertion\Traits\Arg\OrNull;

use Vanchisto\Data\Assertion\Validation as V;

trait NumOrNullTrait
{
    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert int|float|null $value
     */
    public static function argIsNumOrNull(mixed $value, ?string $varName = null): void
    {
        if (!V::isNumOrNull($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert non-negative-int|non-negative-float|null $value
     */
    public static function argIsUNumOrNull(mixed $value, ?string $varName = null): void
    {
        if (!V::isUNumOrNull($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert positive-int|positive-float|null $value
     */
    public static function argIsPosNumOrNull(mixed $value, ?string $varName = null): void
    {
        if (!V::isPosNumOrNull($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert negative-int|negative-float|null $value
     */
    public static function argIsNegNumOrNull(mixed $value, ?string $varName = null): void
    {
        if (!V::isNegNumOrNull($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }
}
