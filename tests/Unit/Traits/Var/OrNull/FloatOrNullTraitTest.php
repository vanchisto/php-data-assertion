<?php declare(strict_types=1);

namespace Tests\Unit\Traits\Var\OrNull;

use Tests\Unit\Traits\OrNullTraitsTestCase;

class FloatOrNullTraitTest extends OrNullTraitsTestCase
{
    /**
     * @return void
     */
    public function testVarIsFloatOrNull(): void
    {
        $this->checkArgOrVarIsSthOrNullFunction(__FUNCTION__);
    }

    /**
     * @return void
     */
    public function testVarIsUFloatOrNull(): void
    {
        $this->checkArgOrVarIsSthOrNullFunction(__FUNCTION__);
    }

    /**
     * @return void
     */
    public function testVarIsPosFloatOrNull(): void
    {
        $this->checkArgOrVarIsSthOrNullFunction(__FUNCTION__);
    }

    /**
     * @return void
     */
    public function testVarIsNegFloatOrNull(): void
    {
        $this->checkArgOrVarIsSthOrNullFunction(__FUNCTION__);
    }
}
