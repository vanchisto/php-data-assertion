<?php declare(strict_types=1);

namespace Vanchisto\Data\Assertion\Traits\Var\ListOf;

use Vanchisto\Data\Assertion\Validation as V;

trait ListTrioOfTrait
{
    /**
     * @param mixed $value
     * @param callable(mixed): bool $validator
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{0: mixed, 1: mixed, 2: mixed} $value
     */
    public static function varIsListTrioOf(mixed $value, callable $validator, ?string $varName = null): void
    {
        if (!V::isListTrioOf($value, $validator)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== BOOL ========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{0: bool, 1: bool, 2: bool} $value
     */
    public static function varIsListTrioOfBool(mixed $value, ?string $varName = null): void
    {
        if (!V::isListTrioOfBool($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== INT =========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{0: int, 1: int, 2: int} $value
     */
    public static function varIsListTrioOfInt(mixed $value, ?string $varName = null): void
    {
        if (!V::isListTrioOfInt($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{0: non-negative-int, 1: non-negative-int, 2: non-negative-int} $value
     */
    public static function varIsListTrioOfUInt(mixed $value, ?string $varName = null): void
    {
        if (!V::isListTrioOfUInt($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{0: positive-int, 1: positive-int, 2: positive-int} $value
     */
    public static function varIsListTrioOfPosInt(mixed $value, ?string $varName = null): void
    {
        if (!V::isListTrioOfPosInt($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{0: negative-int, 1: negative-int, 2: negative-int} $value
     */
    public static function varIsListTrioOfNegInt(mixed $value, ?string $varName = null): void
    {
        if (!V::isListTrioOfNegInt($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{0: positive-int, 1: positive-int, 2: positive-int} $value
     */
    public static function varIsListTrioOfIntId(mixed $value, ?string $varName = null): void
    {
        if (!V::isListTrioOfIntId($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== FLOAT ========================================================= //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{0: float, 1: float, 2: float} $value
     */
    public static function varIsListTrioOfFloat(mixed $value, ?string $varName = null): void
    {
        if (!V::isListTrioOfFloat($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{0: non-negative-float, 1: non-negative-float, 2: non-negative-float} $value
     */
    public static function varIsListTrioOfUFloat(mixed $value, ?string $varName = null): void
    {
        if (!V::isListTrioOfUFloat($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{0: positive-float, 1: positive-float, 2: positive-float} $value
     */
    public static function varIsListTrioOfPosFloat(mixed $value, ?string $varName = null): void
    {
        if (!V::isListTrioOfPosFloat($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{0: negative-float, 1: negative-float, 2: negative-float} $value
     */
    public static function varIsListTrioOfNegFloat(mixed $value, ?string $varName = null): void
    {
        if (!V::isListTrioOfNegFloat($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== NUM =========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{0: int|float, 1: int|float, 2: int|float} $value
     */
    public static function varIsListTrioOfNum(mixed $value, ?string $varName = null): void
    {
        if (!V::isListTrioOfNum($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{0: non-negative-int|non-negative-float, 1: non-negative-int|non-negative-float, 2: non-negative-int|non-negative-float} $value
     */
    public static function varIsListTrioOfUNum(mixed $value, ?string $varName = null): void
    {
        if (!V::isListTrioOfUNum($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{0: positive-int|positive-float, 1: positive-int|positive-float, 2: positive-int|positive-float} $value
     */
    public static function varIsListTrioOfPosNum(mixed $value, ?string $varName = null): void
    {
        if (!V::isListTrioOfPosNum($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{0: negative-int|negative-float, 1: negative-int|negative-float, 2: negative-int|negative-float} $value
     */
    public static function varIsListTrioOfNegNum(mixed $value, ?string $varName = null): void
    {
        if (!V::isListTrioOfNegNum($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== STR =========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{0: string, 1: string, 2: string} $value
     */
    public static function varIsListTrioOfStr(mixed $value, ?string $varName = null): void
    {
        if (!V::isListTrioOfStr($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{0: non-empty-string, 1: non-empty-string, 2: non-empty-string} $value
     */
    public static function varIsListTrioOfStrLen(mixed $value, ?string $varName = null): void
    {
        if (!V::isListTrioOfStrLen($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== MISC ========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{0: resource, 1: resource, 2: resource} $value
     */
    public static function varIsListTrioOfRes(mixed $value, ?string $varName = null): void
    {
        if (!V::isListTrioOfRes($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== OBJ =========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{0: object, 1: object, 2: object} $value
     */
    public static function varIsListTrioOfObj(mixed $value, ?string $varName = null): void
    {
        if (!V::isListTrioOfObj($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{0: class-string, 1: class-string, 2: class-string} $value
     */
    public static function varIsListTrioOfCls(mixed $value, ?string $varName = null): void
    {
        if (!V::isListTrioOfCls($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{0: interface-string, 1: interface-string, 2: interface-string} $value
     */
    public static function varIsListTrioOfIfc(mixed $value, ?string $varName = null): void
    {
        if (!V::isListTrioOfIfc($value)) {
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
     * @phpstan-assert array{0: TObject, 1: TObject, 2: TObject} $value
     */
    public static function varIsListTrioOfObjOf(mixed $value, string $class, ?string $varName = null): void
    {
        if (!V::isListTrioOfObjOf($value, $class)) {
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
     * @phpstan-assert array{0: class-string<TObject>, 1: class-string<TObject>, 2: class-string<TObject>} $value
     */
    public static function varIsListTrioOfClsOf(mixed $value, string $class, ?string $varName = null): void
    {
        if (!V::isListTrioOfClsOf($value, $class)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }
}
