<?php declare(strict_types=1);

namespace Vanchisto\Data\Assertion\Traits\Var;

use Vanchisto\Data\Assertion\Traits\Var\ArrRecOf\ArrRecLenOfTrait;
use Vanchisto\Data\Assertion\Traits\Var\ArrRecOf\ArrRecOfTrait;
use Vanchisto\Data\Assertion\Traits\Var\ArrRecOf\ArrRecPairOfTrait;
use Vanchisto\Data\Assertion\Traits\Var\ArrRecOf\ArrRecQuadOfTrait;
use Vanchisto\Data\Assertion\Traits\Var\ArrRecOf\ArrRecSoloOfTrait;
use Vanchisto\Data\Assertion\Traits\Var\ArrRecOf\ArrRecTrioOfTrait;

trait ArrRecOfTraits
{
    use ArrRecOfTrait;
    use ArrRecLenOfTrait;
    use ArrRecSoloOfTrait;
    use ArrRecPairOfTrait;
    use ArrRecTrioOfTrait;
    use ArrRecQuadOfTrait;
}
