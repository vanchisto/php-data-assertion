<?php declare(strict_types=1);

namespace Tests\Unit\Traits\Var\OrNull;

use Tests\Unit\Traits\OrNullTraitsTestCase;

class IntOrNullTraitTest extends OrNullTraitsTestCase
{
    /**
     * @return void
     */
    public function testVarIsIntOrNull(): void
    {
        $this->checkArgOrVarIsSthOrNullFunction(__FUNCTION__);
    }

    /**
     * @return void
     */
    public function testVarIsUIntOrNull(): void
    {
        $this->checkArgOrVarIsSthOrNullFunction(__FUNCTION__);
    }

    /**
     * @return void
     */
    public function testVarIsPosIntOrNull(): void
    {
        $this->checkArgOrVarIsSthOrNullFunction(__FUNCTION__);
    }

    /**
     * @return void
     */
    public function testVarIsNegIntOrNull(): void
    {
        $this->checkArgOrVarIsSthOrNullFunction(__FUNCTION__);
    }

    /**
     * @return void
     */
    public function testVarIsIntIdOrNull(): void
    {
        $this->checkArgOrVarIsSthOrNullFunction(__FUNCTION__);
    }
}
