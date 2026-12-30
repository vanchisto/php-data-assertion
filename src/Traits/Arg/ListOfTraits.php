<?php declare(strict_types=1);

namespace Vanchisto\Data\Assertion\Traits\Arg;

use Vanchisto\Data\Assertion\Traits\Arg\ListOf\ListLenOfTrait;
use Vanchisto\Data\Assertion\Traits\Arg\ListOf\ListOfTrait;
use Vanchisto\Data\Assertion\Traits\Arg\ListOf\ListPairOfTrait;
use Vanchisto\Data\Assertion\Traits\Arg\ListOf\ListQuadOfTrait;
use Vanchisto\Data\Assertion\Traits\Arg\ListOf\ListSoloOfTrait;
use Vanchisto\Data\Assertion\Traits\Arg\ListOf\ListTrioOfTrait;

trait ListOfTraits
{
    use ListOfTrait;
    use ListLenOfTrait;
    use ListSoloOfTrait;
    use ListPairOfTrait;
    use ListTrioOfTrait;
    use ListQuadOfTrait;
}
