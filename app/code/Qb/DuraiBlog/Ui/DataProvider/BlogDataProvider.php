<?php
namespace Qb\DuraiBlog\Ui\DataProvider;

use Magento\Ui\DataProvider\AbstractDataProvider;
use Qb\DuraiBlog\Model\ResourceModel\Blog\CollectionFactory;

class BlogDataProvider extends AbstractDataProvider
{
    public function __construct(
        $name,
        $primaryFieldName,
        $requestFieldName,
        CollectionFactory $collectionFactory,
        array $meta = [],
        array $data = []
    ) {
        $this->collection = $collectionFactory->create();
        parent::__construct($name, $primaryFieldName, $requestFieldName, $meta, $data);
    }

    public function getData()
    {
        return $this->collection->toArray();
    }
}
