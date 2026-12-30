<?php declare(strict_types=1);

namespace Vanchisto\Data\Assertion\Traits\Var\OrNull;

use Vanchisto\Data\Assertion\Validation as V;

trait StrOrNullTrait
{
    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert string|null $value
     */
    public static function varIsStrOrNull(mixed $value, ?string $varName = null): void
    {
        if (!V::isStrOrNull($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert non-empty-string|null $value
     */
    public static function varIsStrLenOrNull(mixed $value, ?string $varName = null): void
    {
        if (!V::isStrLenOrNull($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert ''|null $value
     */
    public static function varIsEmptyStrOrNull(mixed $value, ?string $varName = null): void
    {
        if (!V::isEmptyStrOrNull($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }
}
