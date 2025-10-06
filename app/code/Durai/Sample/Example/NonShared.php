<?php

namespace Durai\Sample\Example;

#use Magento\Catalog\Model\Product;

class NonShared
{
    /**
     * @var Product
     */
    protected $productName;

    /**
     * Shared constructor.
     *
     * @param Product $product
     */
    public function __construct()
    {
        $this->productName = null;
    }

    /**
     * Example method to get product name
     *
     * @return string
     */
    public function getProductName()
    {
        return $this->productName;
    }

    /**
     * Example method to set product name
     *
     * @param string $name
     * @return void
     */
    public function setProductName($name)
    {
        $this->productName = $name;
    }
}
