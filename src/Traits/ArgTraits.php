<?php declare(strict_types=1);

namespace Vanchisto\Data\Assertion\Traits;

use Vanchisto\Data\Assertion\Traits\Arg\ArrOfTraits;
use Vanchisto\Data\Assertion\Traits\Arg\ArrRecOfTraits;
use Vanchisto\Data\Assertion\Traits\Arg\AssocOfTraits;
use Vanchisto\Data\Assertion\Traits\Arg\BasicTraits;
use Vanchisto\Data\Assertion\Traits\Arg\ListOfTraits;
use Vanchisto\Data\Assertion\Traits\Arg\OrNullTraits;

trait ArgTraits
{
    use BasicTraits;
    use OrNullTraits;
    use ArrOfTraits;
    use ListOfTraits;
    use AssocOfTraits;
    use ArrRecOfTraits;
}
