<?php declare(strict_types=1);

namespace Vanchisto\Data\Assertion\Traits\Var\Basic;

use Vanchisto\Data\Assertion\Validation as V;

trait IntTrait
{
    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert int $value
     */
    public static function varIsInt(mixed $value, ?string $varName = null): void
    {
        if (!V::isInt($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert non-negative-int $value
     */
    public static function varIsUInt(mixed $value, ?string $varName = null): void
    {
        if (!V::isUInt($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert positive-int $value
     */
    public static function varIsPosInt(mixed $value, ?string $varName = null): void
    {
        if (!V::isPosInt($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert negative-int $value
     */
    public static function varIsNegInt(mixed $value, ?string $varName = null): void
    {
        if (!V::isNegInt($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert positive-int $value
     */
    public static function varIsIntId(mixed $value, ?string $varName = null): void
    {
        if (!V::isIntId($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }
}
