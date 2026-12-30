<?php declare(strict_types=1);

namespace Vanchisto\Data\Assertion\Traits\Var\ArrRecOf;

use Vanchisto\Data\Assertion\Validation as V;

trait ArrRecLenOfTrait
{
    /**
     * @param mixed $value
     * @param callable(mixed): bool $validator
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert non-empty-array<non-empty-string, mixed> $value
     */
    public static function varIsArrRecLenOf(mixed $value, callable $validator, ?string $varName = null): void
    {
        if (!V::isArrRecLenOf($value, $validator)) {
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
    public static function varIsArrRecLenOfBool(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecLenOfBool($value)) {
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
    public static function varIsArrRecLenOfInt(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecLenOfInt($value)) {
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
    public static function varIsArrRecLenOfUInt(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecLenOfUInt($value)) {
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
    public static function varIsArrRecLenOfPosInt(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecLenOfPosInt($value)) {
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
    public static function varIsArrRecLenOfNegInt(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecLenOfNegInt($value)) {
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
    public static function varIsArrRecLenOfIntId(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecLenOfIntId($value)) {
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
    public static function varIsArrRecLenOfFloat(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecLenOfFloat($value)) {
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
    public static function varIsArrRecLenOfUFloat(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecLenOfUFloat($value)) {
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
    public static function varIsArrRecLenOfPosFloat(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecLenOfPosFloat($value)) {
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
    public static function varIsArrRecLenOfNegFloat(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecLenOfNegFloat($value)) {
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
    public static function varIsArrRecLenOfNum(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecLenOfNum($value)) {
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
    public static function varIsArrRecLenOfUNum(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecLenOfUNum($value)) {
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
    public static function varIsArrRecLenOfPosNum(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecLenOfPosNum($value)) {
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
    public static function varIsArrRecLenOfNegNum(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecLenOfNegNum($value)) {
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
    public static function varIsArrRecLenOfStr(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecLenOfStr($value)) {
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
    public static function varIsArrRecLenOfStrLen(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecLenOfStrLen($value)) {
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
    public static function varIsArrRecLenOfRes(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecLenOfRes($value)) {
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
    public static function varIsArrRecLenOfObj(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecLenOfObj($value)) {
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
    public static function varIsArrRecLenOfCls(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecLenOfCls($value)) {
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
    public static function varIsArrRecLenOfIfc(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecLenOfIfc($value)) {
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
    public static function varIsArrRecLenOfObjOf(mixed $value, string $class, ?string $varName = null): void
    {
        if (!V::isArrRecLenOfObjOf($value, $class)) {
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
    public static function varIsArrRecLenOfClsOf(mixed $value, string $class, ?string $varName = null): void
    {
        if (!V::isArrRecLenOfClsOf($value, $class)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }
}
