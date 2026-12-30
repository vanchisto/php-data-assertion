<?php declare(strict_types=1);

namespace Vanchisto\Data\Assertion\Traits\Arg;

use Vanchisto\Data\Assertion\Traits\Arg\Basic\ArrRecTrait;
use Vanchisto\Data\Assertion\Traits\Arg\Basic\ArrTrait;
use Vanchisto\Data\Assertion\Traits\Arg\Basic\AssocTrait;
use Vanchisto\Data\Assertion\Traits\Arg\Basic\BoolTrait;
use Vanchisto\Data\Assertion\Traits\Arg\Basic\FloatTrait;
use Vanchisto\Data\Assertion\Traits\Arg\Basic\IntTrait;
use Vanchisto\Data\Assertion\Traits\Arg\Basic\ListTrait;
use Vanchisto\Data\Assertion\Traits\Arg\Basic\MiscTrait;
use Vanchisto\Data\Assertion\Traits\Arg\Basic\NumTrait;
use Vanchisto\Data\Assertion\Traits\Arg\Basic\ObjTrait;
use Vanchisto\Data\Assertion\Traits\Arg\Basic\StrTrait;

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
