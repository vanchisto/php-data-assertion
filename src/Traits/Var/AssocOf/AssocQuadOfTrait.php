<?php declare(strict_types=1);

namespace Vanchisto\Data\Assertion\Traits\Var\AssocOf;

use Vanchisto\Data\Assertion\Validation as V;

trait AssocQuadOfTrait
{
    /**
     * @param mixed $value
     * @param callable(mixed): bool $validator
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{mixed, mixed, mixed, mixed} $value
     */
    public static function varIsAssocQuadOf(mixed $value, callable $validator, ?string $varName = null): void
    {
        if (!V::isAssocQuadOf($value, $validator)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== BOOL ========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{bool, bool, bool, bool} $value
     */
    public static function varIsAssocQuadOfBool(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocQuadOfBool($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== INT =========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{int, int, int, int} $value
     */
    public static function varIsAssocQuadOfInt(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocQuadOfInt($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{non-negative-int, non-negative-int, non-negative-int, non-negative-int} $value
     */
    public static function varIsAssocQuadOfUInt(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocQuadOfUInt($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{positive-int, positive-int, positive-int, positive-int} $value
     */
    public static function varIsAssocQuadOfPosInt(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocQuadOfPosInt($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{negative-int, negative-int, negative-int, negative-int} $value
     */
    public static function varIsAssocQuadOfNegInt(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocQuadOfNegInt($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{positive-int, positive-int, positive-int, positive-int} $value
     */
    public static function varIsAssocQuadOfIntId(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocQuadOfIntId($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== FLOAT ========================================================= //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{float, float, float, float} $value
     */
    public static function varIsAssocQuadOfFloat(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocQuadOfFloat($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{non-negative-float, non-negative-float, non-negative-float, non-negative-float} $value
     */
    public static function varIsAssocQuadOfUFloat(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocQuadOfUFloat($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{positive-float, positive-float, positive-float, positive-float} $value
     */
    public static function varIsAssocQuadOfPosFloat(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocQuadOfPosFloat($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{negative-float, negative-float, negative-float, negative-float} $value
     */
    public static function varIsAssocQuadOfNegFloat(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocQuadOfNegFloat($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== NUM =========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{int|float, int|float, int|float, int|float} $value
     */
    public static function varIsAssocQuadOfNum(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocQuadOfNum($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{non-negative-int|non-negative-float, non-negative-int|non-negative-float, non-negative-int|non-negative-float, non-negative-int|non-negative-float} $value
     */
    public static function varIsAssocQuadOfUNum(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocQuadOfUNum($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{positive-int|positive-float, positive-int|positive-float, positive-int|positive-float, positive-int|positive-float} $value
     */
    public static function varIsAssocQuadOfPosNum(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocQuadOfPosNum($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{negative-int|negative-float, negative-int|negative-float, negative-int|negative-float, negative-int|negative-float} $value
     */
    public static function varIsAssocQuadOfNegNum(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocQuadOfNegNum($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== STR =========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{string, string, string, string} $value
     */
    public static function varIsAssocQuadOfStr(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocQuadOfStr($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{non-empty-string, non-empty-string, non-empty-string, non-empty-string} $value
     */
    public static function varIsAssocQuadOfStrLen(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocQuadOfStrLen($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== MISC ========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{resource, resource, resource, resource} $value
     */
    public static function varIsAssocQuadOfRes(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocQuadOfRes($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== OBJ =========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{object, object, object, object} $value
     */
    public static function varIsAssocQuadOfObj(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocQuadOfObj($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{class-string, class-string, class-string, class-string} $value
     */
    public static function varIsAssocQuadOfCls(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocQuadOfCls($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{interface-string, interface-string, interface-string, interface-string} $value
     */
    public static function varIsAssocQuadOfIfc(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocQuadOfIfc($value)) {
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
     * @phpstan-assert array{TObject, TObject, TObject, TObject} $value
     */
    public static function varIsAssocQuadOfObjOf(mixed $value, string $class, ?string $varName = null): void
    {
        if (!V::isAssocQuadOfObjOf($value, $class)) {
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
     * @phpstan-assert array{class-string<TObject>, class-string<TObject>, class-string<TObject>, class-string<TObject>} $value
     */
    public static function varIsAssocQuadOfClsOf(mixed $value, string $class, ?string $varName = null): void
    {
        if (!V::isAssocQuadOfClsOf($value, $class)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }
}
