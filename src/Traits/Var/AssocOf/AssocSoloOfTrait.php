<?php declare(strict_types=1);

namespace Vanchisto\Data\Assertion\Traits\Var\AssocOf;

use Vanchisto\Data\Assertion\Validation as V;

trait AssocSoloOfTrait
{
    /**
     * @param mixed $value
     * @param callable(mixed): bool $validator
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{mixed} $value
     */
    public static function varIsAssocSoloOf(mixed $value, callable $validator, ?string $varName = null): void
    {
        if (!V::isAssocSoloOf($value, $validator)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== BOOL ========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{bool} $value
     */
    public static function varIsAssocSoloOfBool(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocSoloOfBool($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== INT =========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{int} $value
     */
    public static function varIsAssocSoloOfInt(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocSoloOfInt($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{non-negative-int} $value
     */
    public static function varIsAssocSoloOfUInt(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocSoloOfUInt($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{positive-int} $value
     */
    public static function varIsAssocSoloOfPosInt(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocSoloOfPosInt($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{negative-int} $value
     */
    public static function varIsAssocSoloOfNegInt(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocSoloOfNegInt($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{positive-int} $value
     */
    public static function varIsAssocSoloOfIntId(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocSoloOfIntId($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== FLOAT ========================================================= //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{float} $value
     */
    public static function varIsAssocSoloOfFloat(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocSoloOfFloat($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{non-negative-float} $value
     */
    public static function varIsAssocSoloOfUFloat(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocSoloOfUFloat($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{positive-float} $value
     */
    public static function varIsAssocSoloOfPosFloat(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocSoloOfPosFloat($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{negative-float} $value
     */
    public static function varIsAssocSoloOfNegFloat(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocSoloOfNegFloat($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== NUM =========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{int|float} $value
     */
    public static function varIsAssocSoloOfNum(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocSoloOfNum($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{non-negative-int|non-negative-float} $value
     */
    public static function varIsAssocSoloOfUNum(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocSoloOfUNum($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{positive-int|positive-float} $value
     */
    public static function varIsAssocSoloOfPosNum(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocSoloOfPosNum($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{negative-int|negative-float} $value
     */
    public static function varIsAssocSoloOfNegNum(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocSoloOfNegNum($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== STR =========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{string} $value
     */
    public static function varIsAssocSoloOfStr(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocSoloOfStr($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{non-empty-string} $value
     */
    public static function varIsAssocSoloOfStrLen(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocSoloOfStrLen($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== MISC ========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{resource} $value
     */
    public static function varIsAssocSoloOfRes(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocSoloOfRes($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== OBJ =========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{object} $value
     */
    public static function varIsAssocSoloOfObj(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocSoloOfObj($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{class-string} $value
     */
    public static function varIsAssocSoloOfCls(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocSoloOfCls($value)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\VariableException
     * @phpstan-assert array{interface-string} $value
     */
    public static function varIsAssocSoloOfIfc(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocSoloOfIfc($value)) {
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
     * @phpstan-assert array{TObject} $value
     */
    public static function varIsAssocSoloOfObjOf(mixed $value, string $class, ?string $varName = null): void
    {
        if (!V::isAssocSoloOfObjOf($value, $class)) {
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
     * @phpstan-assert array{class-string<TObject>} $value
     */
    public static function varIsAssocSoloOfClsOf(mixed $value, string $class, ?string $varName = null): void
    {
        if (!V::isAssocSoloOfClsOf($value, $class)) {
            throw static::newVariableException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }
}
