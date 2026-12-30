<?php declare(strict_types=1);

namespace Vanchisto\Data\Assertion\Traits\Var\ArrOf;

use Vanchisto\Data\Assertion\Validation as V;

trait ArrQuadOfTrait
{
    /**
     * @param mixed $value
     * @param callable(mixed): bool $validator
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{mixed, mixed, mixed, mixed} $value
     */
    public static function varIsArrQuadOf(mixed $value, callable $validator, ?string $varName = null): void
    {
        if (!V::isArrQuadOf($value, $validator)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== BOOL ========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{bool, bool, bool, bool} $value
     */
    public static function varIsArrQuadOfBool(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrQuadOfBool($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== INT =========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{int, int, int, int} $value
     */
    public static function varIsArrQuadOfInt(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrQuadOfInt($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{non-negative-int, non-negative-int, non-negative-int, non-negative-int} $value
     */
    public static function varIsArrQuadOfUInt(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrQuadOfUInt($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{positive-int, positive-int, positive-int, positive-int} $value
     */
    public static function varIsArrQuadOfPosInt(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrQuadOfPosInt($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{negative-int, negative-int, negative-int, negative-int} $value
     */
    public static function varIsArrQuadOfNegInt(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrQuadOfNegInt($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{positive-int, positive-int, positive-int, positive-int} $value
     */
    public static function varIsArrQuadOfIntId(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrQuadOfIntId($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== FLOAT ========================================================= //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{float, float, float, float} $value
     */
    public static function varIsArrQuadOfFloat(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrQuadOfFloat($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{non-negative-float, non-negative-float, non-negative-float, non-negative-float} $value
     */
    public static function varIsArrQuadOfUFloat(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrQuadOfUFloat($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{positive-float, positive-float, positive-float, positive-float} $value
     */
    public static function varIsArrQuadOfPosFloat(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrQuadOfPosFloat($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{negative-float, negative-float, negative-float, negative-float} $value
     */
    public static function varIsArrQuadOfNegFloat(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrQuadOfNegFloat($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== NUM =========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{int|float, int|float, int|float, int|float} $value
     */
    public static function varIsArrQuadOfNum(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrQuadOfNum($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{non-negative-int|non-negative-float, non-negative-int|non-negative-float, non-negative-int|non-negative-float, non-negative-int|non-negative-float} $value
     */
    public static function varIsArrQuadOfUNum(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrQuadOfUNum($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{positive-int|positive-float, positive-int|positive-float, positive-int|positive-float, positive-int|positive-float} $value
     */
    public static function varIsArrQuadOfPosNum(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrQuadOfPosNum($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{negative-int|negative-float, negative-int|negative-float, negative-int|negative-float, negative-int|negative-float} $value
     */
    public static function varIsArrQuadOfNegNum(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrQuadOfNegNum($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== STR =========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{string, string, string, string} $value
     */
    public static function varIsArrQuadOfStr(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrQuadOfStr($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{non-empty-string, non-empty-string, non-empty-string, non-empty-string} $value
     */
    public static function varIsArrQuadOfStrLen(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrQuadOfStrLen($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== MISC ========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{resource, resource, resource, resource} $value
     */
    public static function varIsArrQuadOfRes(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrQuadOfRes($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== OBJ =========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{object, object, object, object} $value
     */
    public static function varIsArrQuadOfObj(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrQuadOfObj($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{class-string, class-string, class-string, class-string} $value
     */
    public static function varIsArrQuadOfCls(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrQuadOfCls($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{interface-string, interface-string, interface-string, interface-string} $value
     */
    public static function varIsArrQuadOfIfc(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrQuadOfIfc($value)) {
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
     * @phpstan-assert array{TObject, TObject, TObject, TObject} $value
     */
    public static function varIsArrQuadOfObjOf(mixed $value, string $class, ?string $varName = null): void
    {
        if (!V::isArrQuadOfObjOf($value, $class)) {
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
     * @phpstan-assert array{class-string<TObject>, class-string<TObject>, class-string<TObject>, class-string<TObject>} $value
     */
    public static function varIsArrQuadOfClsOf(mixed $value, string $class, ?string $varName = null): void
    {
        if (!V::isArrQuadOfClsOf($value, $class)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }
}
