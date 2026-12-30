<?php declare(strict_types=1);

namespace Vanchisto\Data\Assertion\Traits\Arg\ArrOf;

use Vanchisto\Data\Assertion\Validation as V;

trait ArrPairOfTrait
{
    /**
     * @param mixed $value
     * @param callable(mixed): bool $validator
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{mixed, mixed} $value
     */
    public static function argIsArrPairOf(mixed $value, callable $validator, ?string $varName = null): void
    {
        if (!V::isArrPairOf($value, $validator)) {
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
    public static function argIsArrPairOfBool(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrPairOfBool($value)) {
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
    public static function argIsArrPairOfInt(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrPairOfInt($value)) {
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
    public static function argIsArrPairOfUInt(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrPairOfUInt($value)) {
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
    public static function argIsArrPairOfPosInt(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrPairOfPosInt($value)) {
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
    public static function argIsArrPairOfNegInt(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrPairOfNegInt($value)) {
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
    public static function argIsArrPairOfIntId(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrPairOfIntId($value)) {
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
    public static function argIsArrPairOfFloat(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrPairOfFloat($value)) {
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
    public static function argIsArrPairOfUFloat(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrPairOfUFloat($value)) {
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
    public static function argIsArrPairOfPosFloat(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrPairOfPosFloat($value)) {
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
    public static function argIsArrPairOfNegFloat(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrPairOfNegFloat($value)) {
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
    public static function argIsArrPairOfNum(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrPairOfNum($value)) {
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
    public static function argIsArrPairOfUNum(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrPairOfUNum($value)) {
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
    public static function argIsArrPairOfPosNum(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrPairOfPosNum($value)) {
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
    public static function argIsArrPairOfNegNum(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrPairOfNegNum($value)) {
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
    public static function argIsArrPairOfStr(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrPairOfStr($value)) {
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
    public static function argIsArrPairOfStrLen(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrPairOfStrLen($value)) {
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
    public static function argIsArrPairOfRes(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrPairOfRes($value)) {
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
    public static function argIsArrPairOfObj(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrPairOfObj($value)) {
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
    public static function argIsArrPairOfCls(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrPairOfCls($value)) {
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
    public static function argIsArrPairOfIfc(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrPairOfIfc($value)) {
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
    public static function argIsArrPairOfObjOf(mixed $value, string $class, ?string $varName = null): void
    {
        if (!V::isArrPairOfObjOf($value, $class)) {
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
    public static function argIsArrPairOfClsOf(mixed $value, string $class, ?string $varName = null): void
    {
        if (!V::isArrPairOfClsOf($value, $class)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }
}
