<?php declare(strict_types=1);

namespace Vanchisto\Data\Assertion\Traits\Var\Basic;

use Vanchisto\Data\Assertion\Validation as V;

trait FloatTrait
{
    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert float $value
     */
    public static function varIsFloat(mixed $value, ?string $varName = null): void
    {
        if (!V::isFloat($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert non-negative-float $value
     */
    public static function varIsUFloat(mixed $value, ?string $varName = null): void
    {
        if (!V::isUFloat($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert positive-float $value
     */
    public static function varIsPosFloat(mixed $value, ?string $varName = null): void
    {
        if (!V::isPosFloat($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert negative-float $value
     */
    public static function varIsNegFloat(mixed $value, ?string $varName = null): void
    {
        if (!V::isNegFloat($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }
}
