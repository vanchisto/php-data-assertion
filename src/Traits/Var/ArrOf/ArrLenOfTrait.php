<?php declare(strict_types=1);

namespace Vanchisto\Data\Assertion\Traits\Var\ArrOf;

use Vanchisto\Data\Assertion\Validation as V;

trait ArrLenOfTrait
{
    /**
     * @param mixed $value
     * @param callable(mixed): bool $validator
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert non-empty-array<mixed> $value
     */
    public static function varIsArrLenOf(mixed $value, callable $validator, ?string $varName = null): void
    {
        if (!V::isArrLenOf($value, $validator)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== BOOL ========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert non-empty-array<bool> $value
     */
    public static function varIsArrLenOfBool(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrLenOfBool($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== INT =========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert non-empty-array<int> $value
     */
    public static function varIsArrLenOfInt(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrLenOfInt($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert non-empty-array<non-negative-int> $value
     */
    public static function varIsArrLenOfUInt(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrLenOfUInt($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert non-empty-array<positive-int> $value
     */
    public static function varIsArrLenOfPosInt(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrLenOfPosInt($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert non-empty-array<negative-int> $value
     */
    public static function varIsArrLenOfNegInt(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrLenOfNegInt($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert non-empty-array<positive-int> $value
     */
    public static function varIsArrLenOfIntId(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrLenOfIntId($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== FLOAT ========================================================= //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert non-empty-array<float> $value
     */
    public static function varIsArrLenOfFloat(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrLenOfFloat($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert non-empty-array<non-negative-float> $value
     */
    public static function varIsArrLenOfUFloat(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrLenOfUFloat($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert non-empty-array<positive-float> $value
     */
    public static function varIsArrLenOfPosFloat(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrLenOfPosFloat($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert non-empty-array<negative-float> $value
     */
    public static function varIsArrLenOfNegFloat(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrLenOfNegFloat($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== NUM =========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert non-empty-array<int|float> $value
     */
    public static function varIsArrLenOfNum(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrLenOfNum($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert non-empty-array<non-negative-int|non-negative-float> $value
     */
    public static function varIsArrLenOfUNum(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrLenOfUNum($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert non-empty-array<positive-int|positive-float> $value
     */
    public static function varIsArrLenOfPosNum(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrLenOfPosNum($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert non-empty-array<negative-int|negative-float> $value
     */
    public static function varIsArrLenOfNegNum(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrLenOfNegNum($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== STR =========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert non-empty-array<string> $value
     */
    public static function varIsArrLenOfStr(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrLenOfStr($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert non-empty-array<non-empty-string> $value
     */
    public static function varIsArrLenOfStrLen(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrLenOfStrLen($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== MISC ========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert non-empty-array<resource> $value
     */
    public static function varIsArrLenOfRes(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrLenOfRes($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== OBJ =========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert non-empty-array<object> $value
     */
    public static function varIsArrLenOfObj(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrLenOfObj($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert non-empty-array<class-string> $value
     */
    public static function varIsArrLenOfCls(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrLenOfCls($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert non-empty-array<interface-string> $value
     */
    public static function varIsArrLenOfIfc(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrLenOfIfc($value)) {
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
     * @phpstan-assert non-empty-array<TObject> $value
     */
    public static function varIsArrLenOfObjOf(mixed $value, string $class, ?string $varName = null): void
    {
        if (!V::isArrLenOfObjOf($value, $class)) {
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
     * @phpstan-assert non-empty-array<class-string<TObject>> $value
     */
    public static function varIsArrLenOfClsOf(mixed $value, string $class, ?string $varName = null): void
    {
        if (!V::isArrLenOfClsOf($value, $class)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }
}
