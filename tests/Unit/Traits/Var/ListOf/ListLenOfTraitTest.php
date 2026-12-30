<?php declare(strict_types=1);

namespace Tests\Unit\Traits\Var\ListOf;

use Tests\Unit\Traits\ArrOfTraitsTestCase;

class ListLenOfTraitTest extends ArrOfTraitsTestCase
{
    /**
     * @return void
     */
    public function testVarIsListLenOf(): void
    {
        $this->checkArgOrVarIsArrOfFunction(__FUNCTION__);
    }

    // ========== BOOL ========================================================== //

    /**
     * @return void
     */
    public function testVarIsListLenOfBool(): void
    {
        $this->checkArgOrVarIsArrOfSthFunction(__FUNCTION__);
    }

    // ========== INT =========================================================== //

    /**
     * @return void
     */
    public function testVarIsListLenOfInt(): void
    {
        $this->checkArgOrVarIsArrOfSthFunction(__FUNCTION__);
    }

    /**
     * @return void
     */
    public function testVarIsListLenOfUInt(): void
    {
        $this->checkArgOrVarIsArrOfSthFunction(__FUNCTION__);
    }

    /**
     * @return void
     */
    public function testVarIsListLenOfPosInt(): void
    {
        $this->checkArgOrVarIsArrOfSthFunction(__FUNCTION__);
    }

    /**
     * @return void
     */
    public function testVarIsListLenOfNegInt(): void
    {
        $this->checkArgOrVarIsArrOfSthFunction(__FUNCTION__);
    }

    /**
     * @return void
     */
    public function testVarIsListLenOfIntId(): void
    {
        $this->checkArgOrVarIsArrOfSthFunction(__FUNCTION__);
    }

    // ========== FLOAT ========================================================= //

    /**
     * @return void
     */
    public function testVarIsListLenOfFloat(): void
    {
        $this->checkArgOrVarIsArrOfSthFunction(__FUNCTION__);
    }

    /**
     * @return void
     */
    public function testVarIsListLenOfUFloat(): void
    {
        $this->checkArgOrVarIsArrOfSthFunction(__FUNCTION__);
    }

    /**
     * @return void
     */
    public function testVarIsListLenOfPosFloat(): void
    {
        $this->checkArgOrVarIsArrOfSthFunction(__FUNCTION__);
    }

    /**
     * @return void
     */
    public function testVarIsListLenOfNegFloat(): void
    {
        $this->checkArgOrVarIsArrOfSthFunction(__FUNCTION__);
    }

    // ========== NUM =========================================================== //

    /**
     * @return void
     */
    public function testVarIsListLenOfNum(): void
    {
        $this->checkArgOrVarIsArrOfSthFunction(__FUNCTION__);
    }

    /**
     * @return void
     */
    public function testVarIsListLenOfUNum(): void
    {
        $this->checkArgOrVarIsArrOfSthFunction(__FUNCTION__);
    }

    /**
     * @return void
     */
    public function testVarIsListLenOfPosNum(): void
    {
        $this->checkArgOrVarIsArrOfSthFunction(__FUNCTION__);
    }

    /**
     * @return void
     */
    public function testVarIsListLenOfNegNum(): void
    {
        $this->checkArgOrVarIsArrOfSthFunction(__FUNCTION__);
    }

    // ========== STR =========================================================== //

    /**
     * @return void
     */
    public function testVarIsListLenOfStr(): void
    {
        $this->checkArgOrVarIsArrOfSthFunction(__FUNCTION__);
    }

    /**
     * @return void
     */
    public function testVarIsListLenOfStrLen(): void
    {
        $this->checkArgOrVarIsArrOfSthFunction(__FUNCTION__);
    }

    // ========== MISC ========================================================== //

    /**
     * @return void
     */
    public function testVarIsListLenOfRes(): void
    {
        $this->checkArgOrVarIsArrOfSthFunction(__FUNCTION__);
    }

    // ========== OBJ =========================================================== //

    /**
     * @return void
     */
    public function testVarIsListLenOfObj(): void
    {
        $this->checkArgOrVarIsArrOfSthFunction(__FUNCTION__);
    }

    /**
     * @return void
     */
    public function testVarIsListLenOfCls(): void
    {
        $this->checkArgOrVarIsArrOfSthFunction(__FUNCTION__);
    }

    /**
     * @return void
     */
    public function testVarIsListLenOfIfc(): void
    {
        $this->checkArgOrVarIsArrOfSthFunction(__FUNCTION__);
    }

    /**
     * @return void
     */
    public function testVarIsListLenOfObjOf(): void
    {
        $this->checkArgOrVarIsArrOfSthOfFunction(__FUNCTION__);
    }

    /**
     * @return void
     */
    public function testVarIsListLenOfClsOf(): void
    {
        $this->checkArgOrVarIsArrOfSthOfFunction(__FUNCTION__);
    }
}
