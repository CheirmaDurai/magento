<?php
namespace Durai\Sample\Model\Catalog;

use Magento\Catalog\Model\Product as MagentoProduct;

class Product extends MagentoProduct
{
    /**
     * Overwrite getName method to return a custom product name.
     *
     * @return string
     */
    public function getName()
    {
        return 'Overwritten Product Name';
    }
}
