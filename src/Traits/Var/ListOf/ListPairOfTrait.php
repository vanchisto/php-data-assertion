<?php declare(strict_types=1);

namespace Vanchisto\Data\Assertion\Traits\Var\ListOf;

use Vanchisto\Data\Assertion\Validation as V;

trait ListPairOfTrait
{
    /**
     * @param mixed $value
     * @param callable(mixed): bool $validator
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{0: mixed, 1: mixed} $value
     */
    public static function varIsListPairOf(mixed $value, callable $validator, ?string $varName = null): void
    {
        if (!V::isListPairOf($value, $validator)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== BOOL ========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{0: bool, 1: bool} $value
     */
    public static function varIsListPairOfBool(mixed $value, ?string $varName = null): void
    {
        if (!V::isListPairOfBool($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== INT =========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{0: int, 1: int} $value
     */
    public static function varIsListPairOfInt(mixed $value, ?string $varName = null): void
    {
        if (!V::isListPairOfInt($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{0: non-negative-int, 1: non-negative-int} $value
     */
    public static function varIsListPairOfUInt(mixed $value, ?string $varName = null): void
    {
        if (!V::isListPairOfUInt($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{0: positive-int, 1: positive-int} $value
     */
    public static function varIsListPairOfPosInt(mixed $value, ?string $varName = null): void
    {
        if (!V::isListPairOfPosInt($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{0: negative-int, 1: negative-int} $value
     */
    public static function varIsListPairOfNegInt(mixed $value, ?string $varName = null): void
    {
        if (!V::isListPairOfNegInt($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{0: positive-int, 1: positive-int} $value
     */
    public static function varIsListPairOfIntId(mixed $value, ?string $varName = null): void
    {
        if (!V::isListPairOfIntId($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== FLOAT ========================================================= //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{0: float, 1: float} $value
     */
    public static function varIsListPairOfFloat(mixed $value, ?string $varName = null): void
    {
        if (!V::isListPairOfFloat($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{0: non-negative-float, 1: non-negative-float} $value
     */
    public static function varIsListPairOfUFloat(mixed $value, ?string $varName = null): void
    {
        if (!V::isListPairOfUFloat($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{0: positive-float, 1: positive-float} $value
     */
    public static function varIsListPairOfPosFloat(mixed $value, ?string $varName = null): void
    {
        if (!V::isListPairOfPosFloat($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{0: negative-float, 1: negative-float} $value
     */
    public static function varIsListPairOfNegFloat(mixed $value, ?string $varName = null): void
    {
        if (!V::isListPairOfNegFloat($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== NUM =========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{0: int|float, 1: int|float} $value
     */
    public static function varIsListPairOfNum(mixed $value, ?string $varName = null): void
    {
        if (!V::isListPairOfNum($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{0: non-negative-int|non-negative-float, 1: non-negative-int|non-negative-float} $value
     */
    public static function varIsListPairOfUNum(mixed $value, ?string $varName = null): void
    {
        if (!V::isListPairOfUNum($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{0: positive-int|positive-float, 1: positive-int|positive-float} $value
     */
    public static function varIsListPairOfPosNum(mixed $value, ?string $varName = null): void
    {
        if (!V::isListPairOfPosNum($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{0: negative-int|negative-float, 1: negative-int|negative-float} $value
     */
    public static function varIsListPairOfNegNum(mixed $value, ?string $varName = null): void
    {
        if (!V::isListPairOfNegNum($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== STR =========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{0: string, 1: string} $value
     */
    public static function varIsListPairOfStr(mixed $value, ?string $varName = null): void
    {
        if (!V::isListPairOfStr($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{0: non-empty-string, 1: non-empty-string} $value
     */
    public static function varIsListPairOfStrLen(mixed $value, ?string $varName = null): void
    {
        if (!V::isListPairOfStrLen($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== MISC ========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{0: resource, 1: resource} $value
     */
    public static function varIsListPairOfRes(mixed $value, ?string $varName = null): void
    {
        if (!V::isListPairOfRes($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== OBJ =========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{0: object, 1: object} $value
     */
    public static function varIsListPairOfObj(mixed $value, ?string $varName = null): void
    {
        if (!V::isListPairOfObj($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{0: class-string, 1: class-string} $value
     */
    public static function varIsListPairOfCls(mixed $value, ?string $varName = null): void
    {
        if (!V::isListPairOfCls($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{0: interface-string, 1: interface-string} $value
     */
    public static function varIsListPairOfIfc(mixed $value, ?string $varName = null): void
    {
        if (!V::isListPairOfIfc($value)) {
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
     * @phpstan-assert array{0: TObject, 1: TObject} $value
     */
    public static function varIsListPairOfObjOf(mixed $value, string $class, ?string $varName = null): void
    {
        if (!V::isListPairOfObjOf($value, $class)) {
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
     * @phpstan-assert array{0: class-string<TObject>, 1: class-string<TObject>} $value
     */
    public static function varIsListPairOfClsOf(mixed $value, string $class, ?string $varName = null): void
    {
        if (!V::isListPairOfClsOf($value, $class)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }
}
