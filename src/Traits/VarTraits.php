<?php declare(strict_types=1);

namespace Vanchisto\Data\Assertion\Traits;

use Vanchisto\Data\Assertion\Traits\Var\ArrOfTraits;
use Vanchisto\Data\Assertion\Traits\Var\ArrRecOfTraits;
use Vanchisto\Data\Assertion\Traits\Var\AssocOfTraits;
use Vanchisto\Data\Assertion\Traits\Var\BasicTraits;
use Vanchisto\Data\Assertion\Traits\Var\ListOfTraits;
use Vanchisto\Data\Assertion\Traits\Var\OrNullTraits;

trait VarTraits
{
    use BasicTraits;
    use OrNullTraits;
    use ArrOfTraits;
    use ListOfTraits;
    use AssocOfTraits;
    use ArrRecOfTraits;
}
