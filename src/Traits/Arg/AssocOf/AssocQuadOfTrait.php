<?php declare(strict_types=1);

namespace Vanchisto\Data\Assertion\Traits\Arg\AssocOf;

use Vanchisto\Data\Assertion\Validation as V;

trait AssocQuadOfTrait
{
    /**
     * @param mixed $value
     * @param callable(mixed): bool $validator
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{mixed, mixed, mixed, mixed} $value
     */
    public static function argIsAssocQuadOf(mixed $value, callable $validator, ?string $varName = null): void
    {
        if (!V::isAssocQuadOf($value, $validator)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== BOOL ========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{bool, bool, bool, bool} $value
     */
    public static function argIsAssocQuadOfBool(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocQuadOfBool($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== INT =========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{int, int, int, int} $value
     */
    public static function argIsAssocQuadOfInt(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocQuadOfInt($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{non-negative-int, non-negative-int, non-negative-int, non-negative-int} $value
     */
    public static function argIsAssocQuadOfUInt(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocQuadOfUInt($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{positive-int, positive-int, positive-int, positive-int} $value
     */
    public static function argIsAssocQuadOfPosInt(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocQuadOfPosInt($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{negative-int, negative-int, negative-int, negative-int} $value
     */
    public static function argIsAssocQuadOfNegInt(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocQuadOfNegInt($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{positive-int, positive-int, positive-int, positive-int} $value
     */
    public static function argIsAssocQuadOfIntId(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocQuadOfIntId($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== FLOAT ========================================================= //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{float, float, float, float} $value
     */
    public static function argIsAssocQuadOfFloat(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocQuadOfFloat($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{non-negative-float, non-negative-float, non-negative-float, non-negative-float} $value
     */
    public static function argIsAssocQuadOfUFloat(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocQuadOfUFloat($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{positive-float, positive-float, positive-float, positive-float} $value
     */
    public static function argIsAssocQuadOfPosFloat(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocQuadOfPosFloat($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{negative-float, negative-float, negative-float, negative-float} $value
     */
    public static function argIsAssocQuadOfNegFloat(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocQuadOfNegFloat($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== NUM =========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{int|float, int|float, int|float, int|float} $value
     */
    public static function argIsAssocQuadOfNum(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocQuadOfNum($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{non-negative-int|non-negative-float, non-negative-int|non-negative-float, non-negative-int|non-negative-float, non-negative-int|non-negative-float} $value
     */
    public static function argIsAssocQuadOfUNum(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocQuadOfUNum($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{positive-int|positive-float, positive-int|positive-float, positive-int|positive-float, positive-int|positive-float} $value
     */
    public static function argIsAssocQuadOfPosNum(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocQuadOfPosNum($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{negative-int|negative-float, negative-int|negative-float, negative-int|negative-float, negative-int|negative-float} $value
     */
    public static function argIsAssocQuadOfNegNum(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocQuadOfNegNum($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== STR =========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{string, string, string, string} $value
     */
    public static function argIsAssocQuadOfStr(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocQuadOfStr($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{non-empty-string, non-empty-string, non-empty-string, non-empty-string} $value
     */
    public static function argIsAssocQuadOfStrLen(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocQuadOfStrLen($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== MISC ========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{resource, resource, resource, resource} $value
     */
    public static function argIsAssocQuadOfRes(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocQuadOfRes($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== OBJ =========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{object, object, object, object} $value
     */
    public static function argIsAssocQuadOfObj(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocQuadOfObj($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{class-string, class-string, class-string, class-string} $value
     */
    public static function argIsAssocQuadOfCls(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocQuadOfCls($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{interface-string, interface-string, interface-string, interface-string} $value
     */
    public static function argIsAssocQuadOfIfc(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocQuadOfIfc($value)) {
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
     * @phpstan-assert array{TObject, TObject, TObject, TObject} $value
     */
    public static function argIsAssocQuadOfObjOf(mixed $value, string $class, ?string $varName = null): void
    {
        if (!V::isAssocQuadOfObjOf($value, $class)) {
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
     * @phpstan-assert array{class-string<TObject>, class-string<TObject>, class-string<TObject>, class-string<TObject>} $value
     */
    public static function argIsAssocQuadOfClsOf(mixed $value, string $class, ?string $varName = null): void
    {
        if (!V::isAssocQuadOfClsOf($value, $class)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }
}
