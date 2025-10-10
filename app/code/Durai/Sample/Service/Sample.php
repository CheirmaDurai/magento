<?php
namespace Durai\Sample\Service;

use Durai\Sample\Service\SampleInterface;

class Sample implements SampleInterface
{
    private $productName = "Default Product";

    public function getProductName()
    {
        return $this->productName;
    }

    public function setProductName($name)
    {
        $this->productName = $name;
    }
}
