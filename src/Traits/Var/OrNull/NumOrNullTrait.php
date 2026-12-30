<?php declare(strict_types=1);

namespace Vanchisto\Data\Assertion\Traits\Var\OrNull;

use Vanchisto\Data\Assertion\Validation as V;

trait NumOrNullTrait
{
    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert int|float|null $value
     */
    public static function varIsNumOrNull(mixed $value, ?string $varName = null): void
    {
        if (!V::isNumOrNull($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert non-negative-int|non-negative-float|null $value
     */
    public static function varIsUNumOrNull(mixed $value, ?string $varName = null): void
    {
        if (!V::isUNumOrNull($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert positive-int|positive-float|null $value
     */
    public static function varIsPosNumOrNull(mixed $value, ?string $varName = null): void
    {
        if (!V::isPosNumOrNull($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert negative-int|negative-float|null $value
     */
    public static function varIsNegNumOrNull(mixed $value, ?string $varName = null): void
    {
        if (!V::isNegNumOrNull($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }
}
