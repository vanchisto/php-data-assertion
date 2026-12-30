<?php declare(strict_types=1);

namespace Vanchisto\Data\Assertion\Traits\Var;

use Vanchisto\Data\Assertion\Traits\Var\Basic\ArrRecTrait;
use Vanchisto\Data\Assertion\Traits\Var\Basic\ArrTrait;
use Vanchisto\Data\Assertion\Traits\Var\Basic\AssocTrait;
use Vanchisto\Data\Assertion\Traits\Var\Basic\BoolTrait;
use Vanchisto\Data\Assertion\Traits\Var\Basic\FloatTrait;
use Vanchisto\Data\Assertion\Traits\Var\Basic\IntTrait;
use Vanchisto\Data\Assertion\Traits\Var\Basic\ListTrait;
use Vanchisto\Data\Assertion\Traits\Var\Basic\MiscTrait;
use Vanchisto\Data\Assertion\Traits\Var\Basic\NumTrait;
use Vanchisto\Data\Assertion\Traits\Var\Basic\ObjTrait;
use Vanchisto\Data\Assertion\Traits\Var\Basic\StrTrait;

trait BasicTraits
{
    use BoolTrait;
    use IntTrait;
    use FloatTrait;
    use NumTrait;
    use StrTrait;
    use MiscTrait;
    use ArrTrait;
    use ListTrait;
    use AssocTrait;
    use ArrRecTrait;
    use ObjTrait;
}
