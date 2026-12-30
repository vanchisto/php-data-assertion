<?php declare(strict_types=1);

namespace Vanchisto\Data\Assertion;

use Vanchisto\Data\Assertion\Traits\ArgTraits;
use Vanchisto\Data\Assertion\Traits\ExceptionTrait;
use Vanchisto\Data\Assertion\Traits\TryGetVariableNameTrait;
use Vanchisto\Data\Assertion\Traits\VarTraits;

class Assertion
{
    use ArgTraits;
    use VarTraits;
    use ExceptionTrait;
    use TryGetVariableNameTrait;
}
