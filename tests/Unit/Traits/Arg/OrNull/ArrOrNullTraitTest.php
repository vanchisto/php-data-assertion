<?php declare(strict_types=1);

namespace Tests\Unit\Traits\Arg\OrNull;

use Tests\Unit\Traits\OrNullTraitsTestCase;

class ArrOrNullTraitTest extends OrNullTraitsTestCase
{
    /**
     * @return void
     */
    public function testArgIsArrOrNull(): void
    {
        $this->checkArgOrVarIsSthOrNullFunction(__FUNCTION__);
    }

    /**
     * @return void
     */
    public function testArgIsArrLenOrNull(): void
    {
        $this->checkArgOrVarIsSthOrNullFunction(__FUNCTION__);
    }

    /**
     * @return void
     */
    public function testArgIsEmptyArrOrNull(): void
    {
        $this->checkArgOrVarIsSthOrNullFunction(__FUNCTION__);
    }

    /**
     * @return void
     */
    public function testArgIsArrSoloOrNull(): void
    {
        $this->checkArgOrVarIsSthOrNullFunction(__FUNCTION__);
    }

    /**
     * @return void
     */
    public function testArgIsArrPairOrNull(): void
    {
        $this->checkArgOrVarIsSthOrNullFunction(__FUNCTION__);
    }

    /**
     * @return void
     */
    public function testArgIsArrTrioOrNull(): void
    {
        $this->checkArgOrVarIsSthOrNullFunction(__FUNCTION__);
    }

    /**
     * @return void
     */
    public function testArgIsArrQuadOrNull(): void
    {
        $this->checkArgOrVarIsSthOrNullFunction(__FUNCTION__);
    }
}
