<?php declare(strict_types=1);

namespace Vanchisto\Data\Assertion\Traits\Var\ArrRecOf;

use Vanchisto\Data\Assertion\Validation as V;

trait ArrRecSoloOfTrait
{
    /**
     * @param mixed $value
     * @param callable(mixed): bool $validator
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{non-empty-string: mixed} $value
     */
    public static function varIsArrRecSoloOf(mixed $value, callable $validator, ?string $varName = null): void
    {
        if (!V::isArrRecSoloOf($value, $validator)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== BOOL ========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{non-empty-string: bool} $value
     */
    public static function varIsArrRecSoloOfBool(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecSoloOfBool($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== INT =========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{non-empty-string: int} $value
     */
    public static function varIsArrRecSoloOfInt(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecSoloOfInt($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{non-empty-string: non-negative-int} $value
     */
    public static function varIsArrRecSoloOfUInt(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecSoloOfUInt($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{non-empty-string: positive-int} $value
     */
    public static function varIsArrRecSoloOfPosInt(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecSoloOfPosInt($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{non-empty-string: negative-int} $value
     */
    public static function varIsArrRecSoloOfNegInt(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecSoloOfNegInt($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{non-empty-string: positive-int} $value
     */
    public static function varIsArrRecSoloOfIntId(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecSoloOfIntId($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== FLOAT ========================================================= //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{non-empty-string: float} $value
     */
    public static function varIsArrRecSoloOfFloat(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecSoloOfFloat($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{non-empty-string: non-negative-float} $value
     */
    public static function varIsArrRecSoloOfUFloat(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecSoloOfUFloat($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{non-empty-string: positive-float} $value
     */
    public static function varIsArrRecSoloOfPosFloat(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecSoloOfPosFloat($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{non-empty-string: negative-float} $value
     */
    public static function varIsArrRecSoloOfNegFloat(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecSoloOfNegFloat($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== NUM =========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{non-empty-string: int|float} $value
     */
    public static function varIsArrRecSoloOfNum(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecSoloOfNum($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{non-empty-string: non-negative-int|non-negative-float} $value
     */
    public static function varIsArrRecSoloOfUNum(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecSoloOfUNum($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{non-empty-string: positive-int|positive-float} $value
     */
    public static function varIsArrRecSoloOfPosNum(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecSoloOfPosNum($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{non-empty-string: negative-int|negative-float} $value
     */
    public static function varIsArrRecSoloOfNegNum(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecSoloOfNegNum($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== STR =========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{non-empty-string: string} $value
     */
    public static function varIsArrRecSoloOfStr(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecSoloOfStr($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{non-empty-string: non-empty-string} $value
     */
    public static function varIsArrRecSoloOfStrLen(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecSoloOfStrLen($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== MISC ========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{non-empty-string: resource} $value
     */
    public static function varIsArrRecSoloOfRes(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecSoloOfRes($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== OBJ =========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{non-empty-string: object} $value
     */
    public static function varIsArrRecSoloOfObj(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecSoloOfObj($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{non-empty-string: class-string} $value
     */
    public static function varIsArrRecSoloOfCls(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecSoloOfCls($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{non-empty-string: interface-string} $value
     */
    public static function varIsArrRecSoloOfIfc(mixed $value, ?string $varName = null): void
    {
        if (!V::isArrRecSoloOfIfc($value)) {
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
     * @phpstan-assert array{non-empty-string: TObject} $value
     */
    public static function varIsArrRecSoloOfObjOf(mixed $value, string $class, ?string $varName = null): void
    {
        if (!V::isArrRecSoloOfObjOf($value, $class)) {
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
     * @phpstan-assert array{non-empty-string: class-string<TObject>} $value
     */
    public static function varIsArrRecSoloOfClsOf(mixed $value, string $class, ?string $varName = null): void
    {
        if (!V::isArrRecSoloOfClsOf($value, $class)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }
}
