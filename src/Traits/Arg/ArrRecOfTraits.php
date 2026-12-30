<?php declare(strict_types=1);

namespace Vanchisto\Data\Assertion\Traits\Arg;

use Vanchisto\Data\Assertion\Traits\Arg\ArrRecOf\ArrRecLenOfTrait;
use Vanchisto\Data\Assertion\Traits\Arg\ArrRecOf\ArrRecOfTrait;
use Vanchisto\Data\Assertion\Traits\Arg\ArrRecOf\ArrRecPairOfTrait;
use Vanchisto\Data\Assertion\Traits\Arg\ArrRecOf\ArrRecQuadOfTrait;
use Vanchisto\Data\Assertion\Traits\Arg\ArrRecOf\ArrRecSoloOfTrait;
use Vanchisto\Data\Assertion\Traits\Arg\ArrRecOf\ArrRecTrioOfTrait;

trait ArrRecOfTraits
{
    use ArrRecOfTrait;
    use ArrRecLenOfTrait;
    use ArrRecSoloOfTrait;
    use ArrRecPairOfTrait;
    use ArrRecTrioOfTrait;
    use ArrRecQuadOfTrait;
}
