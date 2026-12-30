<?php declare(strict_types=1);

namespace Vanchisto\Data\Assertion\Traits\Arg\AssocOf;

use Vanchisto\Data\Assertion\Validation as V;

trait AssocPairOfTrait
{
    /**
     * @param mixed $value
     * @param callable(mixed): bool $validator
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{mixed, mixed} $value
     */
    public static function argIsAssocPairOf(mixed $value, callable $validator, ?string $varName = null): void
    {
        if (!V::isAssocPairOf($value, $validator)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== BOOL ========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{bool, bool} $value
     */
    public static function argIsAssocPairOfBool(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocPairOfBool($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== INT =========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{int, int} $value
     */
    public static function argIsAssocPairOfInt(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocPairOfInt($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{non-negative-int, non-negative-int} $value
     */
    public static function argIsAssocPairOfUInt(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocPairOfUInt($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{positive-int, positive-int} $value
     */
    public static function argIsAssocPairOfPosInt(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocPairOfPosInt($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{negative-int, negative-int} $value
     */
    public static function argIsAssocPairOfNegInt(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocPairOfNegInt($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{positive-int, positive-int} $value
     */
    public static function argIsAssocPairOfIntId(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocPairOfIntId($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== FLOAT ========================================================= //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{float, float} $value
     */
    public static function argIsAssocPairOfFloat(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocPairOfFloat($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{non-negative-float, non-negative-float} $value
     */
    public static function argIsAssocPairOfUFloat(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocPairOfUFloat($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{positive-float, positive-float} $value
     */
    public static function argIsAssocPairOfPosFloat(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocPairOfPosFloat($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{negative-float, negative-float} $value
     */
    public static function argIsAssocPairOfNegFloat(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocPairOfNegFloat($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== NUM =========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{int|float, int|float} $value
     */
    public static function argIsAssocPairOfNum(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocPairOfNum($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{non-negative-int|non-negative-float, non-negative-int|non-negative-float} $value
     */
    public static function argIsAssocPairOfUNum(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocPairOfUNum($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{positive-int|positive-float, positive-int|positive-float} $value
     */
    public static function argIsAssocPairOfPosNum(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocPairOfPosNum($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{negative-int|negative-float, negative-int|negative-float} $value
     */
    public static function argIsAssocPairOfNegNum(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocPairOfNegNum($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== STR =========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{string, string} $value
     */
    public static function argIsAssocPairOfStr(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocPairOfStr($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{non-empty-string, non-empty-string} $value
     */
    public static function argIsAssocPairOfStrLen(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocPairOfStrLen($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== MISC ========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{resource, resource} $value
     */
    public static function argIsAssocPairOfRes(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocPairOfRes($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== OBJ =========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{object, object} $value
     */
    public static function argIsAssocPairOfObj(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocPairOfObj($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{class-string, class-string} $value
     */
    public static function argIsAssocPairOfCls(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocPairOfCls($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{interface-string, interface-string} $value
     */
    public static function argIsAssocPairOfIfc(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocPairOfIfc($value)) {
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
     * @phpstan-assert array{TObject, TObject} $value
     */
    public static function argIsAssocPairOfObjOf(mixed $value, string $class, ?string $varName = null): void
    {
        if (!V::isAssocPairOfObjOf($value, $class)) {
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
     * @phpstan-assert array{class-string<TObject>, class-string<TObject>} $value
     */
    public static function argIsAssocPairOfClsOf(mixed $value, string $class, ?string $varName = null): void
    {
        if (!V::isAssocPairOfClsOf($value, $class)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }
}
