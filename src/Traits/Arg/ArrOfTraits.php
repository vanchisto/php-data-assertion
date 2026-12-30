<?php declare(strict_types=1);

namespace Vanchisto\Data\Assertion\Traits\Arg;

use Vanchisto\Data\Assertion\Traits\Arg\ArrOf\ArrLenOfTrait;
use Vanchisto\Data\Assertion\Traits\Arg\ArrOf\ArrOfTrait;
use Vanchisto\Data\Assertion\Traits\Arg\ArrOf\ArrPairOfTrait;
use Vanchisto\Data\Assertion\Traits\Arg\ArrOf\ArrQuadOfTrait;
use Vanchisto\Data\Assertion\Traits\Arg\ArrOf\ArrSoloOfTrait;
use Vanchisto\Data\Assertion\Traits\Arg\ArrOf\ArrTrioOfTrait;

trait ArrOfTraits
{
    use ArrOfTrait;
    use ArrLenOfTrait;
    use ArrSoloOfTrait;
    use ArrPairOfTrait;
    use ArrTrioOfTrait;
    use ArrQuadOfTrait;
}
