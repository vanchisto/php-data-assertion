<?php declare(strict_types=1);

namespace Vanchisto\Data\Assertion\Traits\Var\Basic;

use Vanchisto\Data\Assertion\Validation as V;

trait AssocTrait
{
    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert associative-array<mixed> $value
     */
    public static function varIsAssoc(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssoc($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert associative-array<mixed> $value
     */
    public static function varIsAssocLen(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocLen($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{} $value
     */
    public static function varIsEmptyAssoc(mixed $value, ?string $varName = null): void
    {
        if (!V::isEmptyAssoc($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{mixed} $value
     */
    public static function varIsAssocSolo(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocSolo($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{mixed, mixed} $value
     */
    public static function varIsAssocPair(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocPair($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{mixed, mixed, mixed} $value
     */
    public static function varIsAssocTrio(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocTrio($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{mixed, mixed, mixed, mixed} $value
     */
    public static function varIsAssocQuad(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocQuad($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }
}
