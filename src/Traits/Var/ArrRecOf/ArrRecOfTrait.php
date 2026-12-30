<?php declare(strict_types=1);

namespace Vanchisto\Data\Assertion\Traits\Var\ArrRecOf;

use Vanchisto\Data\Assertion\Validation as V;

trait ArrRecOfTrait
{
    /**
     * @param mixed $value
     * @param callable(mixed): bool $validator
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert non-empty-array<non-empty-string, mixed> $value
     */
    public static function varIsArrRecOf(mixed $value, callable $validator, ?string $varName = null): void
    {
        if (!V::isArrRecOf($value, $validator)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== BOOL ========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert non-empty-array<non-empty-string, bool> $value
     */
    public static function varIsArrRecOfBool(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecOfBool($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== INT =========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert non-empty-array<non-empty-string, int> $value
     */
    public static function varIsArrRecOfInt(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecOfInt($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert non-empty-array<non-empty-string, non-negative-int> $value
     */
    public static function varIsArrRecOfUInt(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecOfUInt($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert non-empty-array<non-empty-string, positive-int> $value
     */
    public static function varIsArrRecOfPosInt(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecOfPosInt($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert non-empty-array<non-empty-string, negative-int> $value
     */
    public static function varIsArrRecOfNegInt(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecOfNegInt($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert non-empty-array<non-empty-string, positive-int> $value
     */
    public static function varIsArrRecOfIntId(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecOfIntId($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== FLOAT ========================================================= //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert non-empty-array<non-empty-string, float> $value
     */
    public static function varIsArrRecOfFloat(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecOfFloat($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert non-empty-array<non-empty-string, non-negative-float> $value
     */
    public static function varIsArrRecOfUFloat(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecOfUFloat($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert non-empty-array<non-empty-string, positive-float> $value
     */
    public static function varIsArrRecOfPosFloat(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecOfPosFloat($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert non-empty-array<non-empty-string, negative-float> $value
     */
    public static function varIsArrRecOfNegFloat(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecOfNegFloat($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== NUM =========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert non-empty-array<non-empty-string, int|float> $value
     */
    public static function varIsArrRecOfNum(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecOfNum($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert non-empty-array<non-empty-string, non-negative-int|non-negative-float> $value
     */
    public static function varIsArrRecOfUNum(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecOfUNum($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert non-empty-array<non-empty-string, positive-int|positive-float> $value
     */
    public static function varIsArrRecOfPosNum(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecOfPosNum($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert non-empty-array<non-empty-string, negative-int|negative-float> $value
     */
    public static function varIsArrRecOfNegNum(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecOfNegNum($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== STR =========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert non-empty-array<non-empty-string, string> $value
     */
    public static function varIsArrRecOfStr(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecOfStr($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert non-empty-array<non-empty-string, non-empty-string> $value
     */
    public static function varIsArrRecOfStrLen(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecOfStrLen($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== MISC ========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert non-empty-array<non-empty-string, resource> $value
     */
    public static function varIsArrRecOfRes(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecOfRes($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== OBJ =========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert non-empty-array<non-empty-string, object> $value
     */
    public static function varIsArrRecOfObj(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecOfObj($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert non-empty-array<non-empty-string, class-string> $value
     */
    public static function varIsArrRecOfCls(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecOfCls($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert non-empty-array<non-empty-string, interface-string> $value
     */
    public static function varIsArrRecOfIfc(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecOfIfc($value)) {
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
     * @phpstan-assert non-empty-array<non-empty-string, TObject> $value
     */
    public static function varIsArrRecOfObjOf(mixed $value, string $class, ?string $varName = null): void
    {
        if (!V::isArrRecOfObjOf($value, $class)) {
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
     * @phpstan-assert non-empty-array<non-empty-string, class-string<TObject>> $value
     */
    public static function varIsArrRecOfClsOf(mixed $value, string $class, ?string $varName = null): void
    {
        if (!V::isArrRecOfClsOf($value, $class)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }
}
