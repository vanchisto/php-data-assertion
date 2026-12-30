<?php declare(strict_types=1);

namespace Vanchisto\Data\Assertion\Traits\Var\ArrOf;

use Vanchisto\Data\Assertion\Validation as V;

trait ArrPairOfTrait
{
    /**
     * @param mixed $value
     * @param callable(mixed): bool $validator
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{mixed, mixed} $value
     */
    public static function varIsArrPairOf(mixed $value, callable $validator, ?string $varName = null): void
    {
        if (!V::isArrPairOf($value, $validator)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== BOOL ========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{bool, bool} $value
     */
    public static function varIsArrPairOfBool(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrPairOfBool($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== INT =========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{int, int} $value
     */
    public static function varIsArrPairOfInt(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrPairOfInt($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{non-negative-int, non-negative-int} $value
     */
    public static function varIsArrPairOfUInt(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrPairOfUInt($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{positive-int, positive-int} $value
     */
    public static function varIsArrPairOfPosInt(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrPairOfPosInt($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{negative-int, negative-int} $value
     */
    public static function varIsArrPairOfNegInt(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrPairOfNegInt($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{positive-int, positive-int} $value
     */
    public static function varIsArrPairOfIntId(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrPairOfIntId($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== FLOAT ========================================================= //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{float, float} $value
     */
    public static function varIsArrPairOfFloat(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrPairOfFloat($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{non-negative-float, non-negative-float} $value
     */
    public static function varIsArrPairOfUFloat(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrPairOfUFloat($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{positive-float, positive-float} $value
     */
    public static function varIsArrPairOfPosFloat(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrPairOfPosFloat($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{negative-float, negative-float} $value
     */
    public static function varIsArrPairOfNegFloat(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrPairOfNegFloat($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== NUM =========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{int|float, int|float} $value
     */
    public static function varIsArrPairOfNum(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrPairOfNum($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{non-negative-int|non-negative-float, non-negative-int|non-negative-float} $value
     */
    public static function varIsArrPairOfUNum(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrPairOfUNum($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{positive-int|positive-float, positive-int|positive-float} $value
     */
    public static function varIsArrPairOfPosNum(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrPairOfPosNum($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{negative-int|negative-float, negative-int|negative-float} $value
     */
    public static function varIsArrPairOfNegNum(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrPairOfNegNum($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== STR =========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{string, string} $value
     */
    public static function varIsArrPairOfStr(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrPairOfStr($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{non-empty-string, non-empty-string} $value
     */
    public static function varIsArrPairOfStrLen(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrPairOfStrLen($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== MISC ========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{resource, resource} $value
     */
    public static function varIsArrPairOfRes(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrPairOfRes($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== OBJ =========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{object, object} $value
     */
    public static function varIsArrPairOfObj(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrPairOfObj($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{class-string, class-string} $value
     */
    public static function varIsArrPairOfCls(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrPairOfCls($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{interface-string, interface-string} $value
     */
    public static function varIsArrPairOfIfc(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrPairOfIfc($value)) {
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
     * @phpstan-assert array{TObject, TObject} $value
     */
    public static function varIsArrPairOfObjOf(mixed $value, string $class, ?string $varName = null): void
    {
        if (!V::isArrPairOfObjOf($value, $class)) {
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
     * @phpstan-assert array{class-string<TObject>, class-string<TObject>} $value
     */
    public static function varIsArrPairOfClsOf(mixed $value, string $class, ?string $varName = null): void
    {
        if (!V::isArrPairOfClsOf($value, $class)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }
}
