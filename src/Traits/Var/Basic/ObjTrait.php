<?php declare(strict_types=1);

namespace Vanchisto\Data\Assertion\Traits\Var\Basic;

use Vanchisto\Data\Assertion\Validation as V;

trait ObjTrait
{
    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert object $value
     */
    public static function varIsObj(mixed $value, ?string $varName = null): void
    {
        if (!V::isObj($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert class-string $value
     */
    public static function varIsCls(mixed $value, ?string $varName = null): void
    {
        if (!V::isCls($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert interface-string $value
     */
    public static function varIsIfc(mixed $value, ?string $varName = null): void
    {
        if (!V::isIfc($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @template TObject of object
     * @param mixed $value
     * @param class-string<TObject> $class
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert TObject $value
     */
    public static function varIsObjOf(mixed $value, string $class, ?string $varName = null): void
    {
        if (!V::isObjOf($value, $class)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @template TObject of object
     * @param mixed $value
     * @param class-string<TObject> $class
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert class-string<TObject> $value
     */
    public static function varIsClsOf(mixed $value, string $class, ?string $varName = null): void
    {
        if (!V::isClsOf($value, $class)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }
}
