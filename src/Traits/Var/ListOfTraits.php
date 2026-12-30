<?php declare(strict_types=1);

namespace Vanchisto\Data\Assertion\Traits\Var;

use Vanchisto\Data\Assertion\Traits\Var\ListOf\ListLenOfTrait;
use Vanchisto\Data\Assertion\Traits\Var\ListOf\ListOfTrait;
use Vanchisto\Data\Assertion\Traits\Var\ListOf\ListPairOfTrait;
use Vanchisto\Data\Assertion\Traits\Var\ListOf\ListQuadOfTrait;
use Vanchisto\Data\Assertion\Traits\Var\ListOf\ListSoloOfTrait;
use Vanchisto\Data\Assertion\Traits\Var\ListOf\ListTrioOfTrait;

trait ListOfTraits
{
    use ListOfTrait;
    use ListLenOfTrait;
    use ListSoloOfTrait;
    use ListPairOfTrait;
    use ListTrioOfTrait;
    use ListQuadOfTrait;
}
