<?php declare(strict_types=1);

namespace Vanchisto\Data\Assertion\Traits\Var\OrNull;

use Vanchisto\Data\Assertion\Validation as V;

trait IntOrNullTrait
{
    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert int|null $value
     */
    public static function varIsIntOrNull(mixed $value, ?string $varName = null): void
    {
        if (!V::isIntOrNull($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert non-negative-int|null $value
     */
    public static function varIsUIntOrNull(mixed $value, ?string $varName = null): void
    {
        if (!V::isUIntOrNull($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert positive-int|null $value
     */
    public static function varIsPosIntOrNull(mixed $value, ?string $varName = null): void
    {
        if (!V::isPosIntOrNull($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert negative-int|null $value
     */
    public static function varIsNegIntOrNull(mixed $value, ?string $varName = null): void
    {
        if (!V::isNegIntOrNull($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert positive-int|null $value
     */
    public static function varIsIntIdOrNull(mixed $value, ?string $varName = null): void
    {
        if (!V::isIntIdOrNull($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }
}
