<?php declare(strict_types=1);

namespace Tests\Unit\Traits;

use Exception;
use Throwable;
use Vanchisto\Data\Assertion\Traits\ExceptionTrait;

class ExceptionTraitObject
{
    use ExceptionTrait {
        newVariableException as protected origNewVariableException;
        newArgumentException as protected origNewArgumentException;
        fixExceptionFileAndLine as public;
    }

    /**
     * @param string|list<string>|array<string, mixed> $valueInfo
     * @param int $code [optional]
     * @param Throwable|null $previous [optional]
     * @return Exception
     */
    public static function newVariableException(
        string|array $valueInfo,
        int $code = 0,
        ?Throwable $previous = null
    ): Exception {
        return static::origNewVariableException($valueInfo, $code, $previous);
    }

    /**
     * @param string|list<string>|array<string, mixed> $valueInfo
     * @param int $code [optional]
     * @param Throwable|null $previous [optional]
     * @return Exception
     */
    public static function newArgumentException(
        string|array $valueInfo,
        int $code = 0,
        ?Throwable $previous = null
    ): Exception {
        return static::origNewArgumentException($valueInfo, $code, $previous);
    }

    /**
     * @param string $message [optional]
     * @param int $code [optional]
     * @param Throwable|null $previous [optional]
     * @return Exception
     */
    public static function newException(string $message = '', int $code = 0, ?Throwable $previous = null): Exception
    {
        return static::newException2($message, $code, $previous);
    }

    /**
     * @param string $message [optional]
     * @param int $code [optional]
     * @param Throwable|null $previous [optional]
     * @return Exception
     */
    protected static function newException2(string $message = '', int $code = 0, ?Throwable $previous = null): Exception
    {
        return new Exception($message, $code, $previous);
    }
}
