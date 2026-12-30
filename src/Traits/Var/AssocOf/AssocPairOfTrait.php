<?php declare(strict_types=1);

namespace Vanchisto\Data\Assertion\Traits\Var\AssocOf;

use Vanchisto\Data\Assertion\Validation as V;

trait AssocPairOfTrait
{
    /**
     * @param mixed $value
     * @param callable(mixed): bool $validator
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{mixed, mixed} $value
     */
    public static function varIsAssocPairOf(mixed $value, callable $validator, ?string $varName = null): void
    {
        if (!V::isAssocPairOf($value, $validator)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== BOOL ========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{bool, bool} $value
     */
    public static function varIsAssocPairOfBool(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocPairOfBool($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== INT =========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{int, int} $value
     */
    public static function varIsAssocPairOfInt(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocPairOfInt($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{non-negative-int, non-negative-int} $value
     */
    public static function varIsAssocPairOfUInt(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocPairOfUInt($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{positive-int, positive-int} $value
     */
    public static function varIsAssocPairOfPosInt(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocPairOfPosInt($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{negative-int, negative-int} $value
     */
    public static function varIsAssocPairOfNegInt(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocPairOfNegInt($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{positive-int, positive-int} $value
     */
    public static function varIsAssocPairOfIntId(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocPairOfIntId($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== FLOAT ========================================================= //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{float, float} $value
     */
    public static function varIsAssocPairOfFloat(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocPairOfFloat($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{non-negative-float, non-negative-float} $value
     */
    public static function varIsAssocPairOfUFloat(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocPairOfUFloat($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{positive-float, positive-float} $value
     */
    public static function varIsAssocPairOfPosFloat(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocPairOfPosFloat($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{negative-float, negative-float} $value
     */
    public static function varIsAssocPairOfNegFloat(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocPairOfNegFloat($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== NUM =========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{int|float, int|float} $value
     */
    public static function varIsAssocPairOfNum(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocPairOfNum($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{non-negative-int|non-negative-float, non-negative-int|non-negative-float} $value
     */
    public static function varIsAssocPairOfUNum(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocPairOfUNum($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{positive-int|positive-float, positive-int|positive-float} $value
     */
    public static function varIsAssocPairOfPosNum(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocPairOfPosNum($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{negative-int|negative-float, negative-int|negative-float} $value
     */
    public static function varIsAssocPairOfNegNum(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocPairOfNegNum($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== STR =========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{string, string} $value
     */
    public static function varIsAssocPairOfStr(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocPairOfStr($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{non-empty-string, non-empty-string} $value
     */
    public static function varIsAssocPairOfStrLen(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocPairOfStrLen($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== MISC ========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{resource, resource} $value
     */
    public static function varIsAssocPairOfRes(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocPairOfRes($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== OBJ =========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{object, object} $value
     */
    public static function varIsAssocPairOfObj(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocPairOfObj($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{class-string, class-string} $value
     */
    public static function varIsAssocPairOfCls(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocPairOfCls($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{interface-string, interface-string} $value
     */
    public static function varIsAssocPairOfIfc(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocPairOfIfc($value)) {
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
     * @phpstan-assert array{TObject, TObject} $value
     */
    public static function varIsAssocPairOfObjOf(mixed $value, string $class, ?string $varName = null): void
    {
        if (!V::isAssocPairOfObjOf($value, $class)) {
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
     * @phpstan-assert array{class-string<TObject>, class-string<TObject>} $value
     */
    public static function varIsAssocPairOfClsOf(mixed $value, string $class, ?string $varName = null): void
    {
        if (!V::isAssocPairOfClsOf($value, $class)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }
}
