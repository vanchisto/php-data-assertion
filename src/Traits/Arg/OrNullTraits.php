<?php declare(strict_types=1);

namespace Vanchisto\Data\Assertion\Traits\Arg;

use Vanchisto\Data\Assertion\Traits\Arg\OrNull\ArrOrNullTrait;
use Vanchisto\Data\Assertion\Traits\Arg\OrNull\ArrRecOrNullTrait;
use Vanchisto\Data\Assertion\Traits\Arg\OrNull\AssocOrNullTrait;
use Vanchisto\Data\Assertion\Traits\Arg\OrNull\BoolOrNullTrait;
use Vanchisto\Data\Assertion\Traits\Arg\OrNull\FloatOrNullTrait;
use Vanchisto\Data\Assertion\Traits\Arg\OrNull\IntOrNullTrait;
use Vanchisto\Data\Assertion\Traits\Arg\OrNull\ListOrNullTrait;
use Vanchisto\Data\Assertion\Traits\Arg\OrNull\MiscOrNullTrait;
use Vanchisto\Data\Assertion\Traits\Arg\OrNull\NumOrNullTrait;
use Vanchisto\Data\Assertion\Traits\Arg\OrNull\ObjOrNullTrait;
use Vanchisto\Data\Assertion\Traits\Arg\OrNull\StrOrNullTrait;

trait OrNullTraits
{
    use BoolOrNullTrait;
    use IntOrNullTrait;
    use FloatOrNullTrait;
    use NumOrNullTrait;
    use StrOrNullTrait;
    use MiscOrNullTrait;
    use ArrOrNullTrait;
    use ListOrNullTrait;
    use AssocOrNullTrait;
    use ArrRecOrNullTrait;
    use ObjOrNullTrait;
}
