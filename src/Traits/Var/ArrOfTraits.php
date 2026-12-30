<?php declare(strict_types=1);

namespace Vanchisto\Data\Assertion\Traits\Var;

use Vanchisto\Data\Assertion\Traits\Var\ArrOf\ArrLenOfTrait;
use Vanchisto\Data\Assertion\Traits\Var\ArrOf\ArrOfTrait;
use Vanchisto\Data\Assertion\Traits\Var\ArrOf\ArrPairOfTrait;
use Vanchisto\Data\Assertion\Traits\Var\ArrOf\ArrQuadOfTrait;
use Vanchisto\Data\Assertion\Traits\Var\ArrOf\ArrSoloOfTrait;
use Vanchisto\Data\Assertion\Traits\Var\ArrOf\ArrTrioOfTrait;

trait ArrOfTraits
{
    use ArrOfTrait;
    use ArrLenOfTrait;
    use ArrSoloOfTrait;
    use ArrPairOfTrait;
    use ArrTrioOfTrait;
    use ArrQuadOfTrait;
}
