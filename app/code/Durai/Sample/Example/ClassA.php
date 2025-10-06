<?php

namespace Durai\Sample\Example;

use Durai\Sample\Example\Shared;
use Durai\Sample\Example\NonShared;

class ClassA
{
    /**
     * @var Shared
     */
    public $shared;

    public $nonShared;

    /**
     * ClassA constructor.
     *
     * @param Shared $shared
     */
    public function __construct(Shared $shared, NonShared $nonShared)
    {
        $this->shared = $shared;
        $this->nonShared = $nonShared;
    }

    /**
     * Example method to get product name via Shared class
     *
     * @return string
     */
    public function getProductNameFromShared()
    {
        return $this->shared->getProductName();
    }

    public function getProductNameFromNonShared()
    {
        return $this->nonShared->getProductName();
    }
}
