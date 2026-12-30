<?php declare(strict_types=1);

namespace Tests\Unit\Traits\Var\ArrOf;

use Tests\Unit\Traits\ArrOfTraitsTestCase;

class ArrSoloOfTraitTest extends ArrOfTraitsTestCase
{
    /**
     * @return void
     */
    public function testVarIsArrSoloOf(): void
    {
        $this->checkArgOrVarIsArrOfFunction(__FUNCTION__);
    }

    // ========== BOOL ========================================================== //

    /**
     * @return void
     */
    public function testVarIsArrSoloOfBool(): void
    {
        $this->checkArgOrVarIsArrOfSthFunction(__FUNCTION__);
    }

    // ========== INT =========================================================== //

    /**
     * @return void
     */
    public function testVarIsArrSoloOfInt(): void
    {
        $this->checkArgOrVarIsArrOfSthFunction(__FUNCTION__);
    }

    /**
     * @return void
     */
    public function testVarIsArrSoloOfUInt(): void
    {
        $this->checkArgOrVarIsArrOfSthFunction(__FUNCTION__);
    }

    /**
     * @return void
     */
    public function testVarIsArrSoloOfPosInt(): void
    {
        $this->checkArgOrVarIsArrOfSthFunction(__FUNCTION__);
    }

    /**
     * @return void
     */
    public function testVarIsArrSoloOfNegInt(): void
    {
        $this->checkArgOrVarIsArrOfSthFunction(__FUNCTION__);
    }

    /**
     * @return void
     */
    public function testVarIsArrSoloOfIntId(): void
    {
        $this->checkArgOrVarIsArrOfSthFunction(__FUNCTION__);
    }

    // ========== FLOAT ========================================================= //

    /**
     * @return void
     */
    public function testVarIsArrSoloOfFloat(): void
    {
        $this->checkArgOrVarIsArrOfSthFunction(__FUNCTION__);
    }

    /**
     * @return void
     */
    public function testVarIsArrSoloOfUFloat(): void
    {
        $this->checkArgOrVarIsArrOfSthFunction(__FUNCTION__);
    }

    /**
     * @return void
     */
    public function testVarIsArrSoloOfPosFloat(): void
    {
        $this->checkArgOrVarIsArrOfSthFunction(__FUNCTION__);
    }

    /**
     * @return void
     */
    public function testVarIsArrSoloOfNegFloat(): void
    {
        $this->checkArgOrVarIsArrOfSthFunction(__FUNCTION__);
    }

    // ========== NUM =========================================================== //

    /**
     * @return void
     */
    public function testVarIsArrSoloOfNum(): void
    {
        $this->checkArgOrVarIsArrOfSthFunction(__FUNCTION__);
    }

    /**
     * @return void
     */
    public function testVarIsArrSoloOfUNum(): void
    {
        $this->checkArgOrVarIsArrOfSthFunction(__FUNCTION__);
    }

    /**
     * @return void
     */
    public function testVarIsArrSoloOfPosNum(): void
    {
        $this->checkArgOrVarIsArrOfSthFunction(__FUNCTION__);
    }

    /**
     * @return void
     */
    public function testVarIsArrSoloOfNegNum(): void
    {
        $this->checkArgOrVarIsArrOfSthFunction(__FUNCTION__);
    }

    // ========== STR =========================================================== //

    /**
     * @return void
     */
    public function testVarIsArrSoloOfStr(): void
    {
        $this->checkArgOrVarIsArrOfSthFunction(__FUNCTION__);
    }

    /**
     * @return void
     */
    public function testVarIsArrSoloOfStrLen(): void
    {
        $this->checkArgOrVarIsArrOfSthFunction(__FUNCTION__);
    }

    // ========== MISC ========================================================== //

    /**
     * @return void
     */
    public function testVarIsArrSoloOfRes(): void
    {
        $this->checkArgOrVarIsArrOfSthFunction(__FUNCTION__);
    }

    // ========== OBJ =========================================================== //

    /**
     * @return void
     */
    public function testVarIsArrSoloOfObj(): void
    {
        $this->checkArgOrVarIsArrOfSthFunction(__FUNCTION__);
    }

    /**
     * @return void
     */
    public function testVarIsArrSoloOfCls(): void
    {
        $this->checkArgOrVarIsArrOfSthFunction(__FUNCTION__);
    }

    /**
     * @return void
     */
    public function testVarIsArrSoloOfIfc(): void
    {
        $this->checkArgOrVarIsArrOfSthFunction(__FUNCTION__);
    }

    /**
     * @return void
     */
    public function testVarIsArrSoloOfObjOf(): void
    {
        $this->checkArgOrVarIsArrOfSthOfFunction(__FUNCTION__);
    }

    /**
     * @return void
     */
    public function testVarIsArrSoloOfClsOf(): void
    {
        $this->checkArgOrVarIsArrOfSthOfFunction(__FUNCTION__);
    }
}
