<?php declare(strict_types=1);

namespace Vanchisto\Data\Assertion\Traits\Arg;

use Vanchisto\Data\Assertion\Traits\Arg\AssocOf\AssocLenOfTrait;
use Vanchisto\Data\Assertion\Traits\Arg\AssocOf\AssocOfTrait;
use Vanchisto\Data\Assertion\Traits\Arg\AssocOf\AssocPairOfTrait;
use Vanchisto\Data\Assertion\Traits\Arg\AssocOf\AssocQuadOfTrait;
use Vanchisto\Data\Assertion\Traits\Arg\AssocOf\AssocSoloOfTrait;
use Vanchisto\Data\Assertion\Traits\Arg\AssocOf\AssocTrioOfTrait;

trait AssocOfTraits
{
    use AssocOfTrait;
    use AssocLenOfTrait;
    use AssocSoloOfTrait;
    use AssocPairOfTrait;
    use AssocTrioOfTrait;
    use AssocQuadOfTrait;
}
