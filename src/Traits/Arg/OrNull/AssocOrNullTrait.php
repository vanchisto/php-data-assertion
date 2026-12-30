<?php declare(strict_types=1);

namespace Vanchisto\Data\Assertion\Traits\Arg\OrNull;

use Vanchisto\Data\Assertion\Validation as V;

trait AssocOrNullTrait
{
    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert associative-array<mixed>|null $value
     */
    public static function argIsAssocOrNull(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocOrNull($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert associative-array<mixed>|null $value
     */
    public static function argIsAssocLenOrNull(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocLenOrNull($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{}|null $value
     */
    public static function argIsEmptyAssocOrNull(mixed $value, ?string $varName = null): void
    {
        if (!V::isEmptyAssocOrNull($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{mixed}|null $value
     */
    public static function argIsAssocSoloOrNull(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocSoloOrNull($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{mixed, mixed}|null $value
     */
    public static function argIsAssocPairOrNull(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocPairOrNull($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{mixed, mixed, mixed}|null $value
     */
    public static function argIsAssocTrioOrNull(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocTrioOrNull($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{mixed, mixed, mixed, mixed}|null $value
     */
    public static function argIsAssocQuadOrNull(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocQuadOrNull($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }
}
