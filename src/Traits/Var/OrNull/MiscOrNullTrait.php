<?php declare(strict_types=1);

namespace Vanchisto\Data\Assertion\Traits\Var\OrNull;

use Vanchisto\Data\Assertion\Validation as V;

trait MiscOrNullTrait
{
    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert resource|null $value
     */
    public static function varIsResOrNull(mixed $value, ?string $varName = null): void
    {
        if (!V::isResOrNull($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }
}
