<?php declare(strict_types=1);

namespace Vanchisto\Data\Assertion\Traits\Var\AssocOf;

use Vanchisto\Data\Assertion\Validation as V;

trait AssocOfTrait
{
    /**
     * @param mixed $value
     * @param callable(mixed): bool $validator
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert associative-array<mixed> $value
     */
    public static function varIsAssocOf(mixed $value, callable $validator, ?string $varName = null): void
    {
        if (!V::isAssocOf($value, $validator)) {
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
    public static function varIsAssocOfBool(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocOfBool($value)) {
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
    public static function varIsAssocOfInt(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocOfInt($value)) {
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
    public static function varIsAssocOfUInt(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocOfUInt($value)) {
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
    public static function varIsAssocOfPosInt(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocOfPosInt($value)) {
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
    public static function varIsAssocOfNegInt(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocOfNegInt($value)) {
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
    public static function varIsAssocOfIntId(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocOfIntId($value)) {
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
    public static function varIsAssocOfFloat(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocOfFloat($value)) {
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
    public static function varIsAssocOfUFloat(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocOfUFloat($value)) {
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
    public static function varIsAssocOfPosFloat(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocOfPosFloat($value)) {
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
    public static function varIsAssocOfNegFloat(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocOfNegFloat($value)) {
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
    public static function varIsAssocOfNum(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocOfNum($value)) {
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
    public static function varIsAssocOfUNum(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocOfUNum($value)) {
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
    public static function varIsAssocOfPosNum(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocOfPosNum($value)) {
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
    public static function varIsAssocOfNegNum(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocOfNegNum($value)) {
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
    public static function varIsAssocOfStr(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocOfStr($value)) {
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
    public static function varIsAssocOfStrLen(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocOfStrLen($value)) {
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
    public static function varIsAssocOfRes(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocOfRes($value)) {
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
    public static function varIsAssocOfObj(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocOfObj($value)) {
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
    public static function varIsAssocOfCls(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocOfCls($value)) {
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
    public static function varIsAssocOfIfc(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocOfIfc($value)) {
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
    public static function varIsAssocOfObjOf(mixed $value, string $class, ?string $varName = null): void
    {
        if (!V::isAssocOfObjOf($value, $class)) {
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
    public static function varIsAssocOfClsOf(mixed $value, string $class, ?string $varName = null): void
    {
        if (!V::isAssocOfClsOf($value, $class)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }
}
