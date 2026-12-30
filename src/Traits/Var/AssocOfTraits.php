<?php declare(strict_types=1);

namespace Vanchisto\Data\Assertion\Traits\Var;

use Vanchisto\Data\Assertion\Traits\Var\AssocOf\AssocLenOfTrait;
use Vanchisto\Data\Assertion\Traits\Var\AssocOf\AssocOfTrait;
use Vanchisto\Data\Assertion\Traits\Var\AssocOf\AssocPairOfTrait;
use Vanchisto\Data\Assertion\Traits\Var\AssocOf\AssocQuadOfTrait;
use Vanchisto\Data\Assertion\Traits\Var\AssocOf\AssocSoloOfTrait;
use Vanchisto\Data\Assertion\Traits\Var\AssocOf\AssocTrioOfTrait;

trait AssocOfTraits
{
    use AssocOfTrait;
    use AssocLenOfTrait;
    use AssocSoloOfTrait;
    use AssocPairOfTrait;
    use AssocTrioOfTrait;
    use AssocQuadOfTrait;
}
