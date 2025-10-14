<?php
namespace Qb\DuraiBlog\Model\ResourceModel\Blog;

use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;

class Collection extends AbstractCollection
{
    protected $_idFieldName = 'id';

    protected function _construct()
    {
        $this->_init(\Qb\DuraiBlog\Model\Blog::class, \Qb\DuraiBlog\Model\ResourceModel\Blog::class);
    }
}
