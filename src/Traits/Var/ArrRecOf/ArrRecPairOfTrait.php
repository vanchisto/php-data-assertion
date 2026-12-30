<?php declare(strict_types=1);

namespace Vanchisto\Data\Assertion\Traits\Var\ArrRecOf;

use Vanchisto\Data\Assertion\Validation as V;

trait ArrRecPairOfTrait
{
    /**
     * @param mixed $value
     * @param callable(mixed): bool $validator
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{non-empty-string: mixed, non-empty-string: mixed} $value
     */
    public static function varIsArrRecPairOf(mixed $value, callable $validator, ?string $varName = null): void
    {
        if (!V::isArrRecPairOf($value, $validator)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== BOOL ========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{non-empty-string: bool, non-empty-string: bool} $value
     */
    public static function varIsArrRecPairOfBool(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecPairOfBool($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== INT =========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{non-empty-string: int, non-empty-string: int} $value
     */
    public static function varIsArrRecPairOfInt(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecPairOfInt($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{non-empty-string: non-negative-int, non-empty-string: non-negative-int} $value
     */
    public static function varIsArrRecPairOfUInt(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecPairOfUInt($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{non-empty-string: positive-int, non-empty-string: positive-int} $value
     */
    public static function varIsArrRecPairOfPosInt(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecPairOfPosInt($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{non-empty-string: negative-int, non-empty-string: negative-int} $value
     */
    public static function varIsArrRecPairOfNegInt(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecPairOfNegInt($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{non-empty-string: positive-int, non-empty-string: positive-int} $value
     */
    public static function varIsArrRecPairOfIntId(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecPairOfIntId($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== FLOAT ========================================================= //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{non-empty-string: float, non-empty-string: float} $value
     */
    public static function varIsArrRecPairOfFloat(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecPairOfFloat($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{non-empty-string: non-negative-float, non-empty-string: non-negative-float} $value
     */
    public static function varIsArrRecPairOfUFloat(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecPairOfUFloat($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{non-empty-string: positive-float, non-empty-string: positive-float} $value
     */
    public static function varIsArrRecPairOfPosFloat(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecPairOfPosFloat($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{non-empty-string: negative-float, non-empty-string: negative-float} $value
     */
    public static function varIsArrRecPairOfNegFloat(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecPairOfNegFloat($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== NUM =========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{non-empty-string: int|float, non-empty-string: int|float} $value
     */
    public static function varIsArrRecPairOfNum(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecPairOfNum($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{non-empty-string: non-negative-int|non-negative-float, non-empty-string: non-negative-int|non-negative-float} $value
     */
    public static function varIsArrRecPairOfUNum(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecPairOfUNum($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{non-empty-string: positive-int|positive-float, non-empty-string: positive-int|positive-float} $value
     */
    public static function varIsArrRecPairOfPosNum(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecPairOfPosNum($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{non-empty-string: negative-int|negative-float, non-empty-string: negative-int|negative-float} $value
     */
    public static function varIsArrRecPairOfNegNum(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecPairOfNegNum($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== STR =========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{non-empty-string: string, non-empty-string: string} $value
     */
    public static function varIsArrRecPairOfStr(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecPairOfStr($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{non-empty-string: non-empty-string, non-empty-string: non-empty-string} $value
     */
    public static function varIsArrRecPairOfStrLen(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecPairOfStrLen($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== MISC ========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{non-empty-string: resource, non-empty-string: resource} $value
     */
    public static function varIsArrRecPairOfRes(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecPairOfRes($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== OBJ =========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{non-empty-string: object, non-empty-string: object} $value
     */
    public static function varIsArrRecPairOfObj(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecPairOfObj($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{non-empty-string: class-string, non-empty-string: class-string} $value
     */
    public static function varIsArrRecPairOfCls(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecPairOfCls($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{non-empty-string: interface-string, non-empty-string: interface-string} $value
     */
    public static function varIsArrRecPairOfIfc(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecPairOfIfc($value)) {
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
     * @phpstan-assert array{non-empty-string: TObject, non-empty-string: TObject} $value
     */
    public static function varIsArrRecPairOfObjOf(mixed $value, string $class, ?string $varName = null): void
    {
        if (!V::isArrRecPairOfObjOf($value, $class)) {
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
     * @phpstan-assert array{non-empty-string: class-string<TObject>, non-empty-string: class-string<TObject>} $value
     */
    public static function varIsArrRecPairOfClsOf(mixed $value, string $class, ?string $varName = null): void
    {
        if (!V::isArrRecPairOfClsOf($value, $class)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }
}
