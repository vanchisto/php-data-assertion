<?php declare(strict_types=1);

namespace Vanchisto\Data\Assertion\Traits\Arg\ArrRecOf;

use Vanchisto\Data\Assertion\Validation as V;

trait ArrRecTrioOfTrait
{
    /**
     * @param mixed $value
     * @param callable(mixed): bool $validator
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{non-empty-string: mixed, non-empty-string: mixed, non-empty-string: mixed} $value
     */
    public static function argIsArrRecTrioOf(mixed $value, callable $validator, ?string $varName = null): void
    {
        if (!V::isArrRecTrioOf($value, $validator)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== BOOL ========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{non-empty-string: bool, non-empty-string: bool, non-empty-string: bool} $value
     */
    public static function argIsArrRecTrioOfBool(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecTrioOfBool($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== INT =========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{non-empty-string: int, non-empty-string: int, non-empty-string: int} $value
     */
    public static function argIsArrRecTrioOfInt(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecTrioOfInt($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{non-empty-string: non-negative-int, non-empty-string: non-negative-int, non-empty-string: non-negative-int} $value
     */
    public static function argIsArrRecTrioOfUInt(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecTrioOfUInt($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{non-empty-string: positive-int, non-empty-string: positive-int, non-empty-string: positive-int} $value
     */
    public static function argIsArrRecTrioOfPosInt(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecTrioOfPosInt($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{non-empty-string: negative-int, non-empty-string: negative-int, non-empty-string: negative-int} $value
     */
    public static function argIsArrRecTrioOfNegInt(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecTrioOfNegInt($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{non-empty-string: positive-int, non-empty-string: positive-int, non-empty-string: positive-int} $value
     */
    public static function argIsArrRecTrioOfIntId(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecTrioOfIntId($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== FLOAT ========================================================= //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{non-empty-string: float, non-empty-string: float, non-empty-string: float} $value
     */
    public static function argIsArrRecTrioOfFloat(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecTrioOfFloat($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{non-empty-string: non-negative-float, non-empty-string: non-negative-float, non-empty-string: non-negative-float} $value
     */
    public static function argIsArrRecTrioOfUFloat(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecTrioOfUFloat($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{non-empty-string: positive-float, non-empty-string: positive-float, non-empty-string: positive-float} $value
     */
    public static function argIsArrRecTrioOfPosFloat(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecTrioOfPosFloat($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{non-empty-string: negative-float, non-empty-string: negative-float, non-empty-string: negative-float} $value
     */
    public static function argIsArrRecTrioOfNegFloat(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecTrioOfNegFloat($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== NUM =========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{non-empty-string: int|float, non-empty-string: int|float, non-empty-string: int|float} $value
     */
    public static function argIsArrRecTrioOfNum(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecTrioOfNum($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{non-empty-string: non-negative-int|non-negative-float, non-empty-string: non-negative-int|non-negative-float, non-empty-string: non-negative-int|non-negative-float} $value
     */
    public static function argIsArrRecTrioOfUNum(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecTrioOfUNum($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{non-empty-string: positive-int|positive-float, non-empty-string: positive-int|positive-float, non-empty-string: positive-int|positive-float} $value
     */
    public static function argIsArrRecTrioOfPosNum(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecTrioOfPosNum($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{non-empty-string: negative-int|negative-float, non-empty-string: negative-int|negative-float, non-empty-string: negative-int|negative-float} $value
     */
    public static function argIsArrRecTrioOfNegNum(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecTrioOfNegNum($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== STR =========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{non-empty-string: string, non-empty-string: string, non-empty-string: string} $value
     */
    public static function argIsArrRecTrioOfStr(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecTrioOfStr($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{non-empty-string: non-empty-string, non-empty-string: non-empty-string, non-empty-string: non-empty-string} $value
     */
    public static function argIsArrRecTrioOfStrLen(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecTrioOfStrLen($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== MISC ========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{non-empty-string: resource, non-empty-string: resource, non-empty-string: resource} $value
     */
    public static function argIsArrRecTrioOfRes(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecTrioOfRes($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== OBJ =========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{non-empty-string: object, non-empty-string: object, non-empty-string: object} $value
     */
    public static function argIsArrRecTrioOfObj(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecTrioOfObj($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{non-empty-string: class-string, non-empty-string: class-string, non-empty-string: class-string} $value
     */
    public static function argIsArrRecTrioOfCls(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecTrioOfCls($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{non-empty-string: interface-string, non-empty-string: interface-string, non-empty-string: interface-string} $value
     */
    public static function argIsArrRecTrioOfIfc(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecTrioOfIfc($value)) {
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
     * @phpstan-assert array{non-empty-string: TObject, non-empty-string: TObject, non-empty-string: TObject} $value
     */
    public static function argIsArrRecTrioOfObjOf(mixed $value, string $class, ?string $varName = null): void
    {
        if (!V::isArrRecTrioOfObjOf($value, $class)) {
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
     * @phpstan-assert array{non-empty-string: class-string<TObject>, non-empty-string: class-string<TObject>, non-empty-string: class-string<TObject>} $value
     */
    public static function argIsArrRecTrioOfClsOf(mixed $value, string $class, ?string $varName = null): void
    {
        if (!V::isArrRecTrioOfClsOf($value, $class)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }
}
