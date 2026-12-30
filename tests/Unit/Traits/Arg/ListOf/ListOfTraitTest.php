<?php declare(strict_types=1);

namespace Tests\Unit\Traits\Arg\ListOf;

use Tests\Unit\Traits\ArrOfTraitsTestCase;

class ListOfTraitTest extends ArrOfTraitsTestCase
{
    /**
     * @return void
     */
    public function testArgIsListOf(): void
    {
        $this->checkArgOrVarIsArrOfFunction(__FUNCTION__);
    }

    // ========== BOOL ========================================================== //

    /**
     * @return void
     */
    public function testArgIsListOfBool(): void
    {
        $this->checkArgOrVarIsArrOfSthFunction(__FUNCTION__);
    }

    // ========== INT =========================================================== //

    /**
     * @return void
     */
    public function testArgIsListOfInt(): void
    {
        $this->checkArgOrVarIsArrOfSthFunction(__FUNCTION__);
    }

    /**
     * @return void
     */
    public function testArgIsListOfUInt(): void
    {
        $this->checkArgOrVarIsArrOfSthFunction(__FUNCTION__);
    }

    /**
     * @return void
     */
    public function testArgIsListOfPosInt(): void
    {
        $this->checkArgOrVarIsArrOfSthFunction(__FUNCTION__);
    }

    /**
     * @return void
     */
    public function testArgIsListOfNegInt(): void
    {
        $this->checkArgOrVarIsArrOfSthFunction(__FUNCTION__);
    }

    /**
     * @return void
     */
    public function testArgIsListOfIntId(): void
    {
        $this->checkArgOrVarIsArrOfSthFunction(__FUNCTION__);
    }

    // ========== FLOAT ========================================================= //

    /**
     * @return void
     */
    public function testArgIsListOfFloat(): void
    {
        $this->checkArgOrVarIsArrOfSthFunction(__FUNCTION__);
    }

    /**
     * @return void
     */
    public function testArgIsListOfUFloat(): void
    {
        $this->checkArgOrVarIsArrOfSthFunction(__FUNCTION__);
    }

    /**
     * @return void
     */
    public function testArgIsListOfPosFloat(): void
    {
        $this->checkArgOrVarIsArrOfSthFunction(__FUNCTION__);
    }

    /**
     * @return void
     */
    public function testArgIsListOfNegFloat(): void
    {
        $this->checkArgOrVarIsArrOfSthFunction(__FUNCTION__);
    }

    // ========== NUM =========================================================== //

    /**
     * @return void
     */
    public function testArgIsListOfNum(): void
    {
        $this->checkArgOrVarIsArrOfSthFunction(__FUNCTION__);
    }

    /**
     * @return void
     */
    public function testArgIsListOfUNum(): void
    {
        $this->checkArgOrVarIsArrOfSthFunction(__FUNCTION__);
    }

    /**
     * @return void
     */
    public function testArgIsListOfPosNum(): void
    {
        $this->checkArgOrVarIsArrOfSthFunction(__FUNCTION__);
    }

    /**
     * @return void
     */
    public function testArgIsListOfNegNum(): void
    {
        $this->checkArgOrVarIsArrOfSthFunction(__FUNCTION__);
    }

    // ========== STR =========================================================== //

    /**
     * @return void
     */
    public function testArgIsListOfStr(): void
    {
        $this->checkArgOrVarIsArrOfSthFunction(__FUNCTION__);
    }

    /**
     * @return void
     */
    public function testArgIsListOfStrLen(): void
    {
        $this->checkArgOrVarIsArrOfSthFunction(__FUNCTION__);
    }

    // ========== MISC ========================================================== //

    /**
     * @return void
     */
    public function testArgIsListOfRes(): void
    {
        $this->checkArgOrVarIsArrOfSthFunction(__FUNCTION__);
    }

    // ========== OBJ =========================================================== //

    /**
     * @return void
     */
    public function testArgIsListOfObj(): void
    {
        $this->checkArgOrVarIsArrOfSthFunction(__FUNCTION__);
    }

    /**
     * @return void
     */
    public function testArgIsListOfCls(): void
    {
        $this->checkArgOrVarIsArrOfSthFunction(__FUNCTION__);
    }

    /**
     * @return void
     */
    public function testArgIsListOfIfc(): void
    {
        $this->checkArgOrVarIsArrOfSthFunction(__FUNCTION__);
    }

    /**
     * @return void
     */
    public function testArgIsListOfObjOf(): void
    {
        $this->checkArgOrVarIsArrOfSthOfFunction(__FUNCTION__);
    }

    /**
     * @return void
     */
    public function testArgIsListOfClsOf(): void
    {
        $this->checkArgOrVarIsArrOfSthOfFunction(__FUNCTION__);
    }
}
