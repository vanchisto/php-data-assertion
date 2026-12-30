<?php declare(strict_types=1);

namespace Tests\Unit\Traits\Arg\ArrRecOf;

use Tests\Unit\Traits\ArrOfTraitsTestCase;

class ArrRecLenOfTraitTest extends ArrOfTraitsTestCase
{
    /**
     * @return void
     */
    public function testArgIsArrRecLenOf(): void
    {
        $this->checkArgOrVarIsArrOfFunction(__FUNCTION__);
    }

    // ========== BOOL ========================================================== //

    /**
     * @return void
     */
    public function testArgIsArrRecLenOfBool(): void
    {
        $this->checkArgOrVarIsArrOfSthFunction(__FUNCTION__);
    }

    // ========== INT =========================================================== //

    /**
     * @return void
     */
    public function testArgIsArrRecLenOfInt(): void
    {
        $this->checkArgOrVarIsArrOfSthFunction(__FUNCTION__);
    }

    /**
     * @return void
     */
    public function testArgIsArrRecLenOfUInt(): void
    {
        $this->checkArgOrVarIsArrOfSthFunction(__FUNCTION__);
    }

    /**
     * @return void
     */
    public function testArgIsArrRecLenOfPosInt(): void
    {
        $this->checkArgOrVarIsArrOfSthFunction(__FUNCTION__);
    }

    /**
     * @return void
     */
    public function testArgIsArrRecLenOfNegInt(): void
    {
        $this->checkArgOrVarIsArrOfSthFunction(__FUNCTION__);
    }

    /**
     * @return void
     */
    public function testArgIsArrRecLenOfIntId(): void
    {
        $this->checkArgOrVarIsArrOfSthFunction(__FUNCTION__);
    }

    // ========== FLOAT ========================================================= //

    /**
     * @return void
     */
    public function testArgIsArrRecLenOfFloat(): void
    {
        $this->checkArgOrVarIsArrOfSthFunction(__FUNCTION__);
    }

    /**
     * @return void
     */
    public function testArgIsArrRecLenOfUFloat(): void
    {
        $this->checkArgOrVarIsArrOfSthFunction(__FUNCTION__);
    }

    /**
     * @return void
     */
    public function testArgIsArrRecLenOfPosFloat(): void
    {
        $this->checkArgOrVarIsArrOfSthFunction(__FUNCTION__);
    }

    /**
     * @return void
     */
    public function testArgIsArrRecLenOfNegFloat(): void
    {
        $this->checkArgOrVarIsArrOfSthFunction(__FUNCTION__);
    }

    // ========== NUM =========================================================== //

    /**
     * @return void
     */
    public function testArgIsArrRecLenOfNum(): void
    {
        $this->checkArgOrVarIsArrOfSthFunction(__FUNCTION__);
    }

    /**
     * @return void
     */
    public function testArgIsArrRecLenOfUNum(): void
    {
        $this->checkArgOrVarIsArrOfSthFunction(__FUNCTION__);
    }

    /**
     * @return void
     */
    public function testArgIsArrRecLenOfPosNum(): void
    {
        $this->checkArgOrVarIsArrOfSthFunction(__FUNCTION__);
    }

    /**
     * @return void
     */
    public function testArgIsArrRecLenOfNegNum(): void
    {
        $this->checkArgOrVarIsArrOfSthFunction(__FUNCTION__);
    }

    // ========== STR =========================================================== //

    /**
     * @return void
     */
    public function testArgIsArrRecLenOfStr(): void
    {
        $this->checkArgOrVarIsArrOfSthFunction(__FUNCTION__);
    }

    /**
     * @return void
     */
    public function testArgIsArrRecLenOfStrLen(): void
    {
        $this->checkArgOrVarIsArrOfSthFunction(__FUNCTION__);
    }

    // ========== MISC ========================================================== //

    /**
     * @return void
     */
    public function testArgIsArrRecLenOfRes(): void
    {
        $this->checkArgOrVarIsArrOfSthFunction(__FUNCTION__);
    }

    // ========== OBJ =========================================================== //

    /**
     * @return void
     */
    public function testArgIsArrRecLenOfObj(): void
    {
        $this->checkArgOrVarIsArrOfSthFunction(__FUNCTION__);
    }

    /**
     * @return void
     */
    public function testArgIsArrRecLenOfCls(): void
    {
        $this->checkArgOrVarIsArrOfSthFunction(__FUNCTION__);
    }

    /**
     * @return void
     */
    public function testArgIsArrRecLenOfIfc(): void
    {
        $this->checkArgOrVarIsArrOfSthFunction(__FUNCTION__);
    }

    /**
     * @return void
     */
    public function testArgIsArrRecLenOfObjOf(): void
    {
        $this->checkArgOrVarIsArrOfSthOfFunction(__FUNCTION__);
    }

    /**
     * @return void
     */
    public function testArgIsArrRecLenOfClsOf(): void
    {
        $this->checkArgOrVarIsArrOfSthOfFunction(__FUNCTION__);
    }
}
