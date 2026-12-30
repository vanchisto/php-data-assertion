<?php declare(strict_types=1);

namespace Tests\Unit\Traits\Var\OrNull;

use Tests\Unit\Traits\OrNullTraitsTestCase;

class ArrOrNullTraitTest extends OrNullTraitsTestCase
{
    /**
     * @return void
     */
    public function testVarIsArrOrNull(): void
    {
        $this->checkArgOrVarIsSthOrNullFunction(__FUNCTION__);
    }

    /**
     * @return void
     */
    public function testVarIsArrLenOrNull(): void
    {
        $this->checkArgOrVarIsSthOrNullFunction(__FUNCTION__);
    }

    /**
     * @return void
     */
    public function testVarIsEmptyArrOrNull(): void
    {
        $this->checkArgOrVarIsSthOrNullFunction(__FUNCTION__);
    }

    /**
     * @return void
     */
    public function testVarIsArrSoloOrNull(): void
    {
        $this->checkArgOrVarIsSthOrNullFunction(__FUNCTION__);
    }

    /**
     * @return void
     */
    public function testVarIsArrPairOrNull(): void
    {
        $this->checkArgOrVarIsSthOrNullFunction(__FUNCTION__);
    }

    /**
     * @return void
     */
    public function testVarIsArrTrioOrNull(): void
    {
        $this->checkArgOrVarIsSthOrNullFunction(__FUNCTION__);
    }

    /**
     * @return void
     */
    public function testVarIsArrQuadOrNull(): void
    {
        $this->checkArgOrVarIsSthOrNullFunction(__FUNCTION__);
    }
}
