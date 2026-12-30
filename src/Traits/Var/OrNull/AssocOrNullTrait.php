<?php declare(strict_types=1);

namespace Vanchisto\Data\Assertion\Traits\Var\OrNull;

use Vanchisto\Data\Assertion\Validation as V;

trait AssocOrNullTrait
{
    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert associative-array<mixed>|null $value
     */
    public static function varIsAssocOrNull(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocOrNull($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert associative-array<mixed>|null $value
     */
    public static function varIsAssocLenOrNull(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocLenOrNull($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{}|null $value
     */
    public static function varIsEmptyAssocOrNull(mixed $value, ?string $varName = null): void
    {
        if (!V::isEmptyAssocOrNull($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{mixed}|null $value
     */
    public static function varIsAssocSoloOrNull(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocSoloOrNull($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{mixed, mixed}|null $value
     */
    public static function varIsAssocPairOrNull(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocPairOrNull($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{mixed, mixed, mixed}|null $value
     */
    public static function varIsAssocTrioOrNull(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocTrioOrNull($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{mixed, mixed, mixed, mixed}|null $value
     */
    public static function varIsAssocQuadOrNull(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocQuadOrNull($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }
}
