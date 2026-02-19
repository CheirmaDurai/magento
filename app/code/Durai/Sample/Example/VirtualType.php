<?php

namespace Durai\Sample\Example;

use Durai\Sample\Example\ClassA;
class VirtualType
{
    /**
     * @var ClassA
     */
    public $classA;

    public function __construct(ClassA $classA)
    {
        $this->classA = $classA;
    }

    /**
     * Example method to get injected constructor argument value of ClassA property 'name'.
     *
     * @return string
     */
    public function getInjectedConstructorArgumentValue()
    {
        return $this->classA->name;
    }
}
