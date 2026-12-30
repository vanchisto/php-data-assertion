<?php declare(strict_types=1);

namespace Vanchisto\Data\Assertion\Traits\Var\Basic;

use Vanchisto\Data\Assertion\Validation as V;

trait BoolTrait
{
    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert bool $value
     */
    public static function varIsBool(mixed $value, ?string $varName = null): void
    {
        if (!V::isBool($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert true $value
     */
    public static function varIsTrue(mixed $value, ?string $varName = null): void
    {
        if (!V::isTrue($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert false $value
     */
    public static function varIsFalse(mixed $value, ?string $varName = null): void
    {
        if (!V::isFalse($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }
}
