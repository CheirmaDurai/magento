<?php
namespace Qb\DuraiBlog\Model;

use Magento\Framework\Model\AbstractModel;

class Blog extends AbstractModel
{
    protected function _construct()
    {
        $this->_init(\Qb\DuraiBlog\Model\ResourceModel\Blog::class);
    }
}
