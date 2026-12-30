<?php declare(strict_types=1);

namespace Vanchisto\Data\Assertion\Traits\Arg\AssocOf;

use Vanchisto\Data\Assertion\Validation as V;

trait AssocTrioOfTrait
{
    /**
     * @param mixed $value
     * @param callable(mixed): bool $validator
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{mixed, mixed, mixed} $value
     */
    public static function argIsAssocTrioOf(mixed $value, callable $validator, ?string $varName = null): void
    {
        if (!V::isAssocTrioOf($value, $validator)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== BOOL ========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{bool, bool, bool} $value
     */
    public static function argIsAssocTrioOfBool(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocTrioOfBool($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== INT =========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{int, int, int} $value
     */
    public static function argIsAssocTrioOfInt(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocTrioOfInt($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{non-negative-int, non-negative-int, non-negative-int} $value
     */
    public static function argIsAssocTrioOfUInt(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocTrioOfUInt($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{positive-int, positive-int, positive-int} $value
     */
    public static function argIsAssocTrioOfPosInt(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocTrioOfPosInt($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{negative-int, negative-int, negative-int} $value
     */
    public static function argIsAssocTrioOfNegInt(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocTrioOfNegInt($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{positive-int, positive-int, positive-int} $value
     */
    public static function argIsAssocTrioOfIntId(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocTrioOfIntId($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== FLOAT ========================================================= //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{float, float, float} $value
     */
    public static function argIsAssocTrioOfFloat(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocTrioOfFloat($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{non-negative-float, non-negative-float, non-negative-float} $value
     */
    public static function argIsAssocTrioOfUFloat(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocTrioOfUFloat($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{positive-float, positive-float, positive-float} $value
     */
    public static function argIsAssocTrioOfPosFloat(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocTrioOfPosFloat($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{negative-float, negative-float, negative-float} $value
     */
    public static function argIsAssocTrioOfNegFloat(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocTrioOfNegFloat($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== NUM =========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{int|float, int|float, int|float} $value
     */
    public static function argIsAssocTrioOfNum(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocTrioOfNum($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{non-negative-int|non-negative-float, non-negative-int|non-negative-float, non-negative-int|non-negative-float} $value
     */
    public static function argIsAssocTrioOfUNum(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocTrioOfUNum($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{positive-int|positive-float, positive-int|positive-float, positive-int|positive-float} $value
     */
    public static function argIsAssocTrioOfPosNum(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocTrioOfPosNum($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{negative-int|negative-float, negative-int|negative-float, negative-int|negative-float} $value
     */
    public static function argIsAssocTrioOfNegNum(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocTrioOfNegNum($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== STR =========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{string, string, string} $value
     */
    public static function argIsAssocTrioOfStr(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocTrioOfStr($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{non-empty-string, non-empty-string, non-empty-string} $value
     */
    public static function argIsAssocTrioOfStrLen(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocTrioOfStrLen($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== MISC ========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{resource, resource, resource} $value
     */
    public static function argIsAssocTrioOfRes(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocTrioOfRes($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    // ========== OBJ =========================================================== //

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{object, object, object} $value
     */
    public static function argIsAssocTrioOfObj(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocTrioOfObj($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{class-string, class-string, class-string} $value
     */
    public static function argIsAssocTrioOfCls(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocTrioOfCls($value)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }

    /**
     * @param mixed $value
     * @param string $varName [optional]
     * @return void
     * @throws \Vanchisto\Data\Validation\Exceptions\ArgumentException
     * @phpstan-assert array{interface-string, interface-string, interface-string} $value
     */
    public static function argIsAssocTrioOfIfc(mixed $value, ?string $varName = null): void
    {
        if (!V::isAssocTrioOfIfc($value)) {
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
     * @phpstan-assert array{TObject, TObject, TObject} $value
     */
    public static function argIsAssocTrioOfObjOf(mixed $value, string $class, ?string $varName = null): void
    {
        if (!V::isAssocTrioOfObjOf($value, $class)) {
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
     * @phpstan-assert array{class-string<TObject>, class-string<TObject>, class-string<TObject>} $value
     */
    public static function argIsAssocTrioOfClsOf(mixed $value, string $class, ?string $varName = null): void
    {
        if (!V::isAssocTrioOfClsOf($value, $class)) {
            throw static::newArgumentException([$varName ?: (static::tryGetVariableName() ?: 'value') => $value]);
        }
    }
}
