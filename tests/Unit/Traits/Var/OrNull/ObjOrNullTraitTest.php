<?php declare(strict_types=1);

namespace Tests\Unit\Traits\Var\OrNull;

use Tests\Unit\Traits\OrNullTraitsTestCase;

class ObjOrNullTraitTest extends OrNullTraitsTestCase
{
    /**
     * @return void
     */
    public function testVarIsObjOrNull(): void
    {
        $this->checkArgOrVarIsSthOrNullFunction(__FUNCTION__);
    }

    /**
     * @return void
     */
    public function testVarIsClsOrNull(): void
    {
        $this->checkArgOrVarIsSthOrNullFunction(__FUNCTION__);
    }

    /**
     * @return void
     */
    public function testVarIsIfcOrNull(): void
    {
        $this->checkArgOrVarIsSthOrNullFunction(__FUNCTION__);
    }

    /**
     * @return void
     */
    public function testVarIsObjOfOrNull(): void
    {
        $this->checkArgOrVarIsSthOfOrNullFunction(__FUNCTION__);
    }

    /**
     * @return void
     */
    public function testVarIsClsOfOrNull(): void
    {
        $this->checkArgOrVarIsSthOfOrNullFunction(__FUNCTION__);
    }
}
