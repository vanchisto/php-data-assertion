<?php declare(strict_types=1);

namespace Vanchisto\Data\Assertion\Traits\Arg\Basic;

use Vanchisto\Data\Assertion\Validation as V;

trait FloatTrait
{
    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert float $value
     */
    public static function argIsFloat(mixed $value, ?string $varName = null): void
    {
        if (!V::isFloat($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert non-negative-float $value
     */
    public static function argIsUFloat(mixed $value, ?string $varName = null): void
    {
        if (!V::isUFloat($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert positive-float $value
     */
    public static function argIsPosFloat(mixed $value, ?string $varName = null): void
    {
        if (!V::isPosFloat($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert negative-float $value
     */
    public static function argIsNegFloat(mixed $value, ?string $varName = null): void
    {
        if (!V::isNegFloat($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }
}
