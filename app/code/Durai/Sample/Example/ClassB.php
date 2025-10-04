<?php

namespace Durai\Sample\Example;

use Durai\Sample\Example\Shared;

class ClassB
{
    /**
     * @var Shared
     */
    public $shared;

    /**
     * ClassA constructor.
     *
     * @param Shared $shared
     */
    public function __construct(Shared $shared)
    {
        $this->shared = $shared;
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
}
