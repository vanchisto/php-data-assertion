<?php declare(strict_types=1);

namespace Vanchisto\Data\Assertion\Traits\Var\AssocOf;

use Vanchisto\Data\Assertion\Validation as V;

trait AssocLenOfTrait
{
    /**
     * @param mixed $value
     * @param callable(mixed): bool $validator
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert associative-array<mixed> $value
     */
    public static function varIsAssocLenOf(mixed $value, callable $validator, ?string $varName = null): void
    {
        if (!V::isAssocLenOf($value, $validator)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== BOOL ========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert associative-array<bool> $value
     */
    public static function varIsAssocLenOfBool(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocLenOfBool($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== INT =========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert associative-array<int> $value
     */
    public static function varIsAssocLenOfInt(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocLenOfInt($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert associative-array<non-negative-int> $value
     */
    public static function varIsAssocLenOfUInt(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocLenOfUInt($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert associative-array<positive-int> $value
     */
    public static function varIsAssocLenOfPosInt(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocLenOfPosInt($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert associative-array<negative-int> $value
     */
    public static function varIsAssocLenOfNegInt(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocLenOfNegInt($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert associative-array<positive-int> $value
     */
    public static function varIsAssocLenOfIntId(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocLenOfIntId($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== FLOAT ========================================================= //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert associative-array<float> $value
     */
    public static function varIsAssocLenOfFloat(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocLenOfFloat($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert associative-array<non-negative-float> $value
     */
    public static function varIsAssocLenOfUFloat(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocLenOfUFloat($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert associative-array<positive-float> $value
     */
    public static function varIsAssocLenOfPosFloat(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocLenOfPosFloat($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert associative-array<negative-float> $value
     */
    public static function varIsAssocLenOfNegFloat(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocLenOfNegFloat($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== NUM =========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert associative-array<int|float> $value
     */
    public static function varIsAssocLenOfNum(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocLenOfNum($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert associative-array<non-negative-int|non-negative-float> $value
     */
    public static function varIsAssocLenOfUNum(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocLenOfUNum($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert associative-array<positive-int|positive-float> $value
     */
    public static function varIsAssocLenOfPosNum(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocLenOfPosNum($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert associative-array<negative-int|negative-float> $value
     */
    public static function varIsAssocLenOfNegNum(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocLenOfNegNum($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== STR =========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert associative-array<string> $value
     */
    public static function varIsAssocLenOfStr(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocLenOfStr($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert associative-array<non-empty-string> $value
     */
    public static function varIsAssocLenOfStrLen(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocLenOfStrLen($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== MISC ========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert associative-array<resource> $value
     */
    public static function varIsAssocLenOfRes(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocLenOfRes($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== OBJ =========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert associative-array<object> $value
     */
    public static function varIsAssocLenOfObj(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocLenOfObj($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert associative-array<class-string> $value
     */
    public static function varIsAssocLenOfCls(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocLenOfCls($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert associative-array<interface-string> $value
     */
    public static function varIsAssocLenOfIfc(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocLenOfIfc($value)) {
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
     * @phpstan-assert associative-array<TObject> $value
     */
    public static function varIsAssocLenOfObjOf(mixed $value, string $class, ?string $varName = null): void
    {
        if (!V::isAssocLenOfObjOf($value, $class)) {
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
     * @phpstan-assert associative-array<class-string<TObject>> $value
     */
    public static function varIsAssocLenOfClsOf(mixed $value, string $class, ?string $varName = null): void
    {
        if (!V::isAssocLenOfClsOf($value, $class)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }
}
