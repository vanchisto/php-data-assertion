<?php declare(strict_types=1);

namespace Vanchisto\Data\Assertion\Traits\Var;

use Vanchisto\Data\Assertion\Traits\Var\OrNull\ArrOrNullTrait;
use Vanchisto\Data\Assertion\Traits\Var\OrNull\ArrRecOrNullTrait;
use Vanchisto\Data\Assertion\Traits\Var\OrNull\AssocOrNullTrait;
use Vanchisto\Data\Assertion\Traits\Var\OrNull\BoolOrNullTrait;
use Vanchisto\Data\Assertion\Traits\Var\OrNull\FloatOrNullTrait;
use Vanchisto\Data\Assertion\Traits\Var\OrNull\IntOrNullTrait;
use Vanchisto\Data\Assertion\Traits\Var\OrNull\ListOrNullTrait;
use Vanchisto\Data\Assertion\Traits\Var\OrNull\MiscOrNullTrait;
use Vanchisto\Data\Assertion\Traits\Var\OrNull\NumOrNullTrait;
use Vanchisto\Data\Assertion\Traits\Var\OrNull\ObjOrNullTrait;
use Vanchisto\Data\Assertion\Traits\Var\OrNull\StrOrNullTrait;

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
