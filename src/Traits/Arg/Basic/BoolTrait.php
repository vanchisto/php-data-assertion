<?php declare(strict_types=1);

namespace Vanchisto\Data\Assertion\Traits\Arg\Basic;

use Vanchisto\Data\Assertion\Validation as V;

trait BoolTrait
{
    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert bool $value
     */
    public static function argIsBool(mixed $value, ?string $varName = null): void
    {
        if (!V::isBool($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert true $value
     */
    public static function argIsTrue(mixed $value, ?string $varName = null): void
    {
        if (!V::isTrue($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert false $value
     */
    public static function argIsFalse(mixed $value, ?string $varName = null): void
    {
        if (!V::isFalse($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }
}
