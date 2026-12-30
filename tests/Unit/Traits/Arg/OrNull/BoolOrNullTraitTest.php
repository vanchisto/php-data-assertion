<?php declare(strict_types=1);

namespace Tests\Unit\Traits\Arg\OrNull;

use Tests\Unit\Traits\OrNullTraitsTestCase;

class BoolOrNullTraitTest extends OrNullTraitsTestCase
{
    /**
     * @return void
     */
    public function testArgIsBoolOrNull(): void
    {
        $this->checkArgOrVarIsSthOrNullFunction(__FUNCTION__);
    }

    /**
     * @return void
     */
    public function testArgIsTrueOrNull(): void
    {
        $this->checkArgOrVarIsSthOrNullFunction(__FUNCTION__);
    }

    /**
     * @return void
     */
    public function testArgIsFalseOrNull(): void
    {
        $this->checkArgOrVarIsSthOrNullFunction(__FUNCTION__);
    }
}
