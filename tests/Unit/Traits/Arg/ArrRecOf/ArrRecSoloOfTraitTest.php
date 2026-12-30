<?php declare(strict_types=1);

namespace Tests\Unit\Traits\Arg\ArrRecOf;

use Tests\Unit\Traits\ArrOfTraitsTestCase;

class ArrRecSoloOfTraitTest extends ArrOfTraitsTestCase
{
    /**
     * @return void
     */
    public function testArgIsArrRecSoloOf(): void
    {
        $this->checkArgOrVarIsArrOfFunction(__FUNCTION__);
    }

    // ========== BOOL ========================================================== //

    /**
     * @return void
     */
    public function testArgIsArrRecSoloOfBool(): void
    {
        $this->checkArgOrVarIsArrOfSthFunction(__FUNCTION__);
    }

    // ========== INT =========================================================== //

    /**
     * @return void
     */
    public function testArgIsArrRecSoloOfInt(): void
    {
        $this->checkArgOrVarIsArrOfSthFunction(__FUNCTION__);
    }

    /**
     * @return void
     */
    public function testArgIsArrRecSoloOfUInt(): void
    {
        $this->checkArgOrVarIsArrOfSthFunction(__FUNCTION__);
    }

    /**
     * @return void
     */
    public function testArgIsArrRecSoloOfPosInt(): void
    {
        $this->checkArgOrVarIsArrOfSthFunction(__FUNCTION__);
    }

    /**
     * @return void
     */
    public function testArgIsArrRecSoloOfNegInt(): void
    {
        $this->checkArgOrVarIsArrOfSthFunction(__FUNCTION__);
    }

    /**
     * @return void
     */
    public function testArgIsArrRecSoloOfIntId(): void
    {
        $this->checkArgOrVarIsArrOfSthFunction(__FUNCTION__);
    }

    // ========== FLOAT ========================================================= //

    /**
     * @return void
     */
    public function testArgIsArrRecSoloOfFloat(): void
    {
        $this->checkArgOrVarIsArrOfSthFunction(__FUNCTION__);
    }

    /**
     * @return void
     */
    public function testArgIsArrRecSoloOfUFloat(): void
    {
        $this->checkArgOrVarIsArrOfSthFunction(__FUNCTION__);
    }

    /**
     * @return void
     */
    public function testArgIsArrRecSoloOfPosFloat(): void
    {
        $this->checkArgOrVarIsArrOfSthFunction(__FUNCTION__);
    }

    /**
     * @return void
     */
    public function testArgIsArrRecSoloOfNegFloat(): void
    {
        $this->checkArgOrVarIsArrOfSthFunction(__FUNCTION__);
    }

    // ========== NUM =========================================================== //

    /**
     * @return void
     */
    public function testArgIsArrRecSoloOfNum(): void
    {
        $this->checkArgOrVarIsArrOfSthFunction(__FUNCTION__);
    }

    /**
     * @return void
     */
    public function testArgIsArrRecSoloOfUNum(): void
    {
        $this->checkArgOrVarIsArrOfSthFunction(__FUNCTION__);
    }

    /**
     * @return void
     */
    public function testArgIsArrRecSoloOfPosNum(): void
    {
        $this->checkArgOrVarIsArrOfSthFunction(__FUNCTION__);
    }

    /**
     * @return void
     */
    public function testArgIsArrRecSoloOfNegNum(): void
    {
        $this->checkArgOrVarIsArrOfSthFunction(__FUNCTION__);
    }

    // ========== STR =========================================================== //

    /**
     * @return void
     */
    public function testArgIsArrRecSoloOfStr(): void
    {
        $this->checkArgOrVarIsArrOfSthFunction(__FUNCTION__);
    }

    /**
     * @return void
     */
    public function testArgIsArrRecSoloOfStrLen(): void
    {
        $this->checkArgOrVarIsArrOfSthFunction(__FUNCTION__);
    }

    // ========== MISC ========================================================== //

    /**
     * @return void
     */
    public function testArgIsArrRecSoloOfRes(): void
    {
        $this->checkArgOrVarIsArrOfSthFunction(__FUNCTION__);
    }

    // ========== OBJ =========================================================== //

    /**
     * @return void
     */
    public function testArgIsArrRecSoloOfObj(): void
    {
        $this->checkArgOrVarIsArrOfSthFunction(__FUNCTION__);
    }

    /**
     * @return void
     */
    public function testArgIsArrRecSoloOfCls(): void
    {
        $this->checkArgOrVarIsArrOfSthFunction(__FUNCTION__);
    }

    /**
     * @return void
     */
    public function testArgIsArrRecSoloOfIfc(): void
    {
        $this->checkArgOrVarIsArrOfSthFunction(__FUNCTION__);
    }

    /**
     * @return void
     */
    public function testArgIsArrRecSoloOfObjOf(): void
    {
        $this->checkArgOrVarIsArrOfSthOfFunction(__FUNCTION__);
    }

    /**
     * @return void
     */
    public function testArgIsArrRecSoloOfClsOf(): void
    {
        $this->checkArgOrVarIsArrOfSthOfFunction(__FUNCTION__);
    }
}
