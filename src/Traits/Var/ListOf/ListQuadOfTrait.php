<?php declare(strict_types=1);

namespace Vanchisto\Data\Assertion\Traits\Var\ListOf;

use Vanchisto\Data\Assertion\Validation as V;

trait ListQuadOfTrait
{
    /**
     * @param mixed $value
     * @param callable(mixed): bool $validator
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{0: mixed, 1: mixed, 2: mixed, 3: mixed} $value
     */
    public static function varIsListQuadOf(mixed $value, callable $validator, ?string $varName = null): void
    {
        if (!V::isListQuadOf($value, $validator)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== BOOL ========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{0: bool, 1: bool, 2: bool, 3: bool} $value
     */
    public static function varIsListQuadOfBool(mixed $value, ?string $varName = null): void
    {
        if (!V::isListQuadOfBool($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== INT =========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{0: int, 1: int, 2: int, 3: int} $value
     */
    public static function varIsListQuadOfInt(mixed $value, ?string $varName = null): void
    {
        if (!V::isListQuadOfInt($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{0: non-negative-int, 1: non-negative-int, 2: non-negative-int, 3: non-negative-int} $value
     */
    public static function varIsListQuadOfUInt(mixed $value, ?string $varName = null): void
    {
        if (!V::isListQuadOfUInt($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{0: positive-int, 1: positive-int, 2: positive-int, 3: positive-int} $value
     */
    public static function varIsListQuadOfPosInt(mixed $value, ?string $varName = null): void
    {
        if (!V::isListQuadOfPosInt($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{0: negative-int, 1: negative-int, 2: negative-int, 3: negative-int} $value
     */
    public static function varIsListQuadOfNegInt(mixed $value, ?string $varName = null): void
    {
        if (!V::isListQuadOfNegInt($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{0: positive-int, 1: positive-int, 2: positive-int, 3: positive-int} $value
     */
    public static function varIsListQuadOfIntId(mixed $value, ?string $varName = null): void
    {
        if (!V::isListQuadOfIntId($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== FLOAT ========================================================= //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{0: float, 1: float, 2: float, 3: float} $value
     */
    public static function varIsListQuadOfFloat(mixed $value, ?string $varName = null): void
    {
        if (!V::isListQuadOfFloat($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{0: non-negative-float, 1: non-negative-float, 2: non-negative-float, 3: non-negative-float} $value
     */
    public static function varIsListQuadOfUFloat(mixed $value, ?string $varName = null): void
    {
        if (!V::isListQuadOfUFloat($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{0: positive-float, 1: positive-float, 2: positive-float, 3: positive-float} $value
     */
    public static function varIsListQuadOfPosFloat(mixed $value, ?string $varName = null): void
    {
        if (!V::isListQuadOfPosFloat($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{0: negative-float, 1: negative-float, 2: negative-float, 3: negative-float} $value
     */
    public static function varIsListQuadOfNegFloat(mixed $value, ?string $varName = null): void
    {
        if (!V::isListQuadOfNegFloat($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== NUM =========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{0: int|float, 1: int|float, 2: int|float, 3: int|float} $value
     */
    public static function varIsListQuadOfNum(mixed $value, ?string $varName = null): void
    {
        if (!V::isListQuadOfNum($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{0: non-negative-int|non-negative-float, 1: non-negative-int|non-negative-float, 2: non-negative-int|non-negative-float, 3: non-negative-int|non-negative-float} $value
     */
    public static function varIsListQuadOfUNum(mixed $value, ?string $varName = null): void
    {
        if (!V::isListQuadOfUNum($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{0: positive-int|positive-float, 1: positive-int|positive-float, 2: positive-int|positive-float, 3: positive-int|positive-float} $value
     */
    public static function varIsListQuadOfPosNum(mixed $value, ?string $varName = null): void
    {
        if (!V::isListQuadOfPosNum($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{0: negative-int|negative-float, 1: negative-int|negative-float, 2: negative-int|negative-float, 3: negative-int|negative-float} $value
     */
    public static function varIsListQuadOfNegNum(mixed $value, ?string $varName = null): void
    {
        if (!V::isListQuadOfNegNum($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== STR =========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{0: string, 1: string, 2: string, 3: string} $value
     */
    public static function varIsListQuadOfStr(mixed $value, ?string $varName = null): void
    {
        if (!V::isListQuadOfStr($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{0: non-empty-string, 1: non-empty-string, 2: non-empty-string, 3: non-empty-string} $value
     */
    public static function varIsListQuadOfStrLen(mixed $value, ?string $varName = null): void
    {
        if (!V::isListQuadOfStrLen($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== MISC ========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{0: resource, 1: resource, 2: resource, 3: resource} $value
     */
    public static function varIsListQuadOfRes(mixed $value, ?string $varName = null): void
    {
        if (!V::isListQuadOfRes($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== OBJ =========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{0: object, 1: object, 2: object, 3: object} $value
     */
    public static function varIsListQuadOfObj(mixed $value, ?string $varName = null): void
    {
        if (!V::isListQuadOfObj($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{0: class-string, 1: class-string, 2: class-string, 3: class-string} $value
     */
    public static function varIsListQuadOfCls(mixed $value, ?string $varName = null): void
    {
        if (!V::isListQuadOfCls($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{0: interface-string, 1: interface-string, 2: interface-string, 3: interface-string} $value
     */
    public static function varIsListQuadOfIfc(mixed $value, ?string $varName = null): void
    {
        if (!V::isListQuadOfIfc($value)) {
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
     * @phpstan-assert array{0: TObject, 1: TObject, 2: TObject, 3: TObject} $value
     */
    public static function varIsListQuadOfObjOf(mixed $value, string $class, ?string $varName = null): void
    {
        if (!V::isListQuadOfObjOf($value, $class)) {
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
     * @phpstan-assert array{0: class-string<TObject>, 1: class-string<TObject>, 2: class-string<TObject>, 3: class-string<TObject>} $value
     */
    public static function varIsListQuadOfClsOf(mixed $value, string $class, ?string $varName = null): void
    {
        if (!V::isListQuadOfClsOf($value, $class)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }
}
