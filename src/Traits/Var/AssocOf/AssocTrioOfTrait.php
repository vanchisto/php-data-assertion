<?php declare(strict_types=1);

namespace Vanchisto\Data\Assertion\Traits\Var\AssocOf;

use Vanchisto\Data\Assertion\Validation as V;

trait AssocTrioOfTrait
{
    /**
     * @param mixed $value
     * @param callable(mixed): bool $validator
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{mixed, mixed, mixed} $value
     */
    public static function varIsAssocTrioOf(mixed $value, callable $validator, ?string $varName = null): void
    {
        if (!V::isAssocTrioOf($value, $validator)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== BOOL ========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{bool, bool, bool} $value
     */
    public static function varIsAssocTrioOfBool(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocTrioOfBool($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== INT =========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{int, int, int} $value
     */
    public static function varIsAssocTrioOfInt(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocTrioOfInt($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{non-negative-int, non-negative-int, non-negative-int} $value
     */
    public static function varIsAssocTrioOfUInt(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocTrioOfUInt($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{positive-int, positive-int, positive-int} $value
     */
    public static function varIsAssocTrioOfPosInt(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocTrioOfPosInt($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{negative-int, negative-int, negative-int} $value
     */
    public static function varIsAssocTrioOfNegInt(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocTrioOfNegInt($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{positive-int, positive-int, positive-int} $value
     */
    public static function varIsAssocTrioOfIntId(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocTrioOfIntId($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== FLOAT ========================================================= //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{float, float, float} $value
     */
    public static function varIsAssocTrioOfFloat(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocTrioOfFloat($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{non-negative-float, non-negative-float, non-negative-float} $value
     */
    public static function varIsAssocTrioOfUFloat(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocTrioOfUFloat($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{positive-float, positive-float, positive-float} $value
     */
    public static function varIsAssocTrioOfPosFloat(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocTrioOfPosFloat($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{negative-float, negative-float, negative-float} $value
     */
    public static function varIsAssocTrioOfNegFloat(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocTrioOfNegFloat($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== NUM =========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{int|float, int|float, int|float} $value
     */
    public static function varIsAssocTrioOfNum(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocTrioOfNum($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{non-negative-int|non-negative-float, non-negative-int|non-negative-float, non-negative-int|non-negative-float} $value
     */
    public static function varIsAssocTrioOfUNum(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocTrioOfUNum($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{positive-int|positive-float, positive-int|positive-float, positive-int|positive-float} $value
     */
    public static function varIsAssocTrioOfPosNum(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocTrioOfPosNum($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{negative-int|negative-float, negative-int|negative-float, negative-int|negative-float} $value
     */
    public static function varIsAssocTrioOfNegNum(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocTrioOfNegNum($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== STR =========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{string, string, string} $value
     */
    public static function varIsAssocTrioOfStr(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocTrioOfStr($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{non-empty-string, non-empty-string, non-empty-string} $value
     */
    public static function varIsAssocTrioOfStrLen(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocTrioOfStrLen($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== MISC ========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{resource, resource, resource} $value
     */
    public static function varIsAssocTrioOfRes(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocTrioOfRes($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== OBJ =========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{object, object, object} $value
     */
    public static function varIsAssocTrioOfObj(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocTrioOfObj($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{class-string, class-string, class-string} $value
     */
    public static function varIsAssocTrioOfCls(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocTrioOfCls($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{interface-string, interface-string, interface-string} $value
     */
    public static function varIsAssocTrioOfIfc(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocTrioOfIfc($value)) {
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
     * @phpstan-assert array{TObject, TObject, TObject} $value
     */
    public static function varIsAssocTrioOfObjOf(mixed $value, string $class, ?string $varName = null): void
    {
        if (!V::isAssocTrioOfObjOf($value, $class)) {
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
     * @phpstan-assert array{class-string<TObject>, class-string<TObject>, class-string<TObject>} $value
     */
    public static function varIsAssocTrioOfClsOf(mixed $value, string $class, ?string $varName = null): void
    {
        if (!V::isAssocTrioOfClsOf($value, $class)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }
}
