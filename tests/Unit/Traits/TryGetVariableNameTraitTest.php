<?php declare(strict_types=1);

namespace Tests\Unit\Traits;

use Mockery;
use Vanchisto\Data\Assertion\Assertion as A;
use Vanchisto\Testing\PHPUnit\MockeryTestCase;

class TryGetVariableNameTraitTest extends MockeryTestCase
{
    /**
     * @return void
     */
    public function testTryGetVariableName(): void
    {
        /** @var \Mockery\MockInterface&TryGetVariableNameTraitObject $mock */
        $mock = Mockery::mock(TryGetVariableNameTraitObject::class)->makePartial();

        $code42 = true;
        /** @phpstan-ignore staticMethod.alreadyNarrowedType */
        A::varIsBool($code42);
        $line = __LINE__ - 1;

        $mock->expects('debugBacktrace')->times(6)->with(DEBUG_BACKTRACE_IGNORE_ARGS, 2)->andReturn(
            [
                ['file' => __FILE__, 'line' => 1, 'function' => 'non-existent-function'],
                ['file' => __FILE__, 'line' => $line, 'function' => 'varIsBool'],
                ['file' => __FILE__, 'line' => 1, 'function' => 'non-existent-function']
            ],
            [
                ['file' => __FILE__, 'line' => 1, 'function' => 'non-existent-function'],
                ['file' => __FILE__, 'line' => $line, 'function' => 'argIsNull'], // incorrect function
                ['file' => __FILE__, 'line' => 1, 'function' => 'non-existent-function']
            ],
            [
                ['file' => __FILE__, 'line' => 1, 'function' => 'non-existent-function'],
                ['file' => 'non-existent-file', 'line' => $line, 'function' => 'varIsBool'], // non-existent file
                ['file' => __FILE__, 'line' => 1, 'function' => 'non-existent-function']
            ],
            [
                ['file' => __FILE__, 'line' => 1, 'function' => 'non-existent-function'],
                ['line' => $line, 'function' => 'varIsBool'], // no file
                ['file' => __FILE__, 'line' => 1, 'function' => 'non-existent-function']
            ],
            [
                ['file' => __FILE__, 'line' => 1, 'function' => 'non-existent-function'],
                ['file' => __FILE__, 'function' => 'varIsBool'], // no line
                ['file' => __FILE__, 'line' => 1, 'function' => 'non-existent-function']
            ],
            [
                ['file' => __FILE__, 'line' => $line, 'function' => 'varIsBool'] // not enough records
            ]
        );
        $mock->expects('debugBacktrace')->never();

        $this->assertSame('code42', $mock::tryGetVariableName());
        $this->assertNull($mock::tryGetVariableName());
        $this->assertNull($mock::tryGetVariableName());
        $this->assertNull($mock::tryGetVariableName());
        $this->assertNull($mock::tryGetVariableName());
        $this->assertNull($mock::tryGetVariableName());
    }
}
