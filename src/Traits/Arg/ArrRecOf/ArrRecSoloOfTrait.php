<?php declare(strict_types=1);

namespace Vanchisto\Data\Assertion\Traits\Arg\ArrRecOf;

use Vanchisto\Data\Assertion\Validation as V;

trait ArrRecSoloOfTrait
{
    /**
     * @param mixed $value
     * @param callable(mixed): bool $validator
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{non-empty-string: mixed} $value
     */
    public static function argIsArrRecSoloOf(mixed $value, callable $validator, ?string $varName = null): void
    {
        if (!V::isArrRecSoloOf($value, $validator)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== BOOL ========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{non-empty-string: bool} $value
     */
    public static function argIsArrRecSoloOfBool(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecSoloOfBool($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== INT =========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{non-empty-string: int} $value
     */
    public static function argIsArrRecSoloOfInt(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecSoloOfInt($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{non-empty-string: non-negative-int} $value
     */
    public static function argIsArrRecSoloOfUInt(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecSoloOfUInt($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{non-empty-string: positive-int} $value
     */
    public static function argIsArrRecSoloOfPosInt(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecSoloOfPosInt($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{non-empty-string: negative-int} $value
     */
    public static function argIsArrRecSoloOfNegInt(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecSoloOfNegInt($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{non-empty-string: positive-int} $value
     */
    public static function argIsArrRecSoloOfIntId(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecSoloOfIntId($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== FLOAT ========================================================= //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{non-empty-string: float} $value
     */
    public static function argIsArrRecSoloOfFloat(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecSoloOfFloat($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{non-empty-string: non-negative-float} $value
     */
    public static function argIsArrRecSoloOfUFloat(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecSoloOfUFloat($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{non-empty-string: positive-float} $value
     */
    public static function argIsArrRecSoloOfPosFloat(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecSoloOfPosFloat($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{non-empty-string: negative-float} $value
     */
    public static function argIsArrRecSoloOfNegFloat(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecSoloOfNegFloat($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== NUM =========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{non-empty-string: int|float} $value
     */
    public static function argIsArrRecSoloOfNum(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecSoloOfNum($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{non-empty-string: non-negative-int|non-negative-float} $value
     */
    public static function argIsArrRecSoloOfUNum(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecSoloOfUNum($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{non-empty-string: positive-int|positive-float} $value
     */
    public static function argIsArrRecSoloOfPosNum(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecSoloOfPosNum($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{non-empty-string: negative-int|negative-float} $value
     */
    public static function argIsArrRecSoloOfNegNum(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecSoloOfNegNum($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== STR =========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{non-empty-string: string} $value
     */
    public static function argIsArrRecSoloOfStr(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecSoloOfStr($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{non-empty-string: non-empty-string} $value
     */
    public static function argIsArrRecSoloOfStrLen(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecSoloOfStrLen($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== MISC ========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{non-empty-string: resource} $value
     */
    public static function argIsArrRecSoloOfRes(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecSoloOfRes($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== OBJ =========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{non-empty-string: object} $value
     */
    public static function argIsArrRecSoloOfObj(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecSoloOfObj($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{non-empty-string: class-string} $value
     */
    public static function argIsArrRecSoloOfCls(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecSoloOfCls($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{non-empty-string: interface-string} $value
     */
    public static function argIsArrRecSoloOfIfc(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecSoloOfIfc($value)) {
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
     * @phpstan-assert array{non-empty-string: TObject} $value
     */
    public static function argIsArrRecSoloOfObjOf(mixed $value, string $class, ?string $varName = null): void
    {
        if (!V::isArrRecSoloOfObjOf($value, $class)) {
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
     * @phpstan-assert array{non-empty-string: class-string<TObject>} $value
     */
    public static function argIsArrRecSoloOfClsOf(mixed $value, string $class, ?string $varName = null): void
    {
        if (!V::isArrRecSoloOfClsOf($value, $class)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }
}
