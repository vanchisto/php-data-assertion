<?php declare(strict_types=1);

namespace Vanchisto\Data\Assertion\Traits\Arg\AssocOf;

use Vanchisto\Data\Assertion\Validation as V;

trait AssocOfTrait
{
    /**
     * @param mixed $value
     * @param callable(mixed): bool $validator
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert associative-array<mixed> $value
     */
    public static function argIsAssocOf(mixed $value, callable $validator, ?string $varName = null): void
    {
        if (!V::isAssocOf($value, $validator)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== BOOL ========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert associative-array<bool> $value
     */
    public static function argIsAssocOfBool(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocOfBool($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== INT =========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert associative-array<int> $value
     */
    public static function argIsAssocOfInt(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocOfInt($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert associative-array<non-negative-int> $value
     */
    public static function argIsAssocOfUInt(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocOfUInt($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert associative-array<positive-int> $value
     */
    public static function argIsAssocOfPosInt(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocOfPosInt($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert associative-array<negative-int> $value
     */
    public static function argIsAssocOfNegInt(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocOfNegInt($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert associative-array<positive-int> $value
     */
    public static function argIsAssocOfIntId(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocOfIntId($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== FLOAT ========================================================= //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert associative-array<float> $value
     */
    public static function argIsAssocOfFloat(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocOfFloat($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert associative-array<non-negative-float> $value
     */
    public static function argIsAssocOfUFloat(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocOfUFloat($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert associative-array<positive-float> $value
     */
    public static function argIsAssocOfPosFloat(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocOfPosFloat($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert associative-array<negative-float> $value
     */
    public static function argIsAssocOfNegFloat(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocOfNegFloat($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== NUM =========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert associative-array<int|float> $value
     */
    public static function argIsAssocOfNum(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocOfNum($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert associative-array<non-negative-int|non-negative-float> $value
     */
    public static function argIsAssocOfUNum(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocOfUNum($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert associative-array<positive-int|positive-float> $value
     */
    public static function argIsAssocOfPosNum(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocOfPosNum($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert associative-array<negative-int|negative-float> $value
     */
    public static function argIsAssocOfNegNum(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocOfNegNum($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== STR =========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert associative-array<string> $value
     */
    public static function argIsAssocOfStr(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocOfStr($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert associative-array<non-empty-string> $value
     */
    public static function argIsAssocOfStrLen(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocOfStrLen($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== MISC ========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert associative-array<resource> $value
     */
    public static function argIsAssocOfRes(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocOfRes($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== OBJ =========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert associative-array<object> $value
     */
    public static function argIsAssocOfObj(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocOfObj($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert associative-array<class-string> $value
     */
    public static function argIsAssocOfCls(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocOfCls($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert associative-array<interface-string> $value
     */
    public static function argIsAssocOfIfc(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocOfIfc($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @template TObject of object
     * @param mixed $value
     * @param class-string<TObject> $class
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert associative-array<TObject> $value
     */
    public static function argIsAssocOfObjOf(mixed $value, string $class, ?string $varName = null): void
    {
        if (!V::isAssocOfObjOf($value, $class)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @template TObject of object
     * @param mixed $value
     * @param class-string<TObject> $class
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert associative-array<class-string<TObject>> $value
     */
    public static function argIsAssocOfClsOf(mixed $value, string $class, ?string $varName = null): void
    {
        if (!V::isAssocOfClsOf($value, $class)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }
}
