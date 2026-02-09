<?php

namespace Qb\DuraiBlog\Model\Resolver;

use Magento\Framework\GraphQl\Query\ResolverInterface;
use Magento\Framework\GraphQl\Config\Element\Field;
use Magento\Framework\GraphQl\Schema\Type\ResolveInfo;
use Qb\DuraiBlog\Model\BlogFactory;
use Qb\DuraiBlog\Model\ResourceModel\Blog\CollectionFactory;

class Blogs implements ResolverInterface
{
    /**
     * @var BlogFactory
     */
    protected $blogFactory;
    /**
     * @var CollectionFactory
     */
    protected $collectionFactory;

    /**
     * Constructor
     *
     * @param BlogFactory $blogFactory
     * @param CollectionFactory $collectionFactory
     */
    public function __construct(
        BlogFactory $blogFactory,
        CollectionFactory $collectionFactory
    ) {
        $this->blogFactory = $blogFactory;
        $this->collectionFactory = $collectionFactory;
    }

    /**
     * Resolve blog details with pagination and search
     *
     * @param Field $field
     * @param mixed $context
     * @param ResolveInfo $info
     * @param array|null $value
     * @param array|null $args
     * @return array
     */
    public function resolve(
        Field $field,
        $context,
        ResolveInfo $info,
        array $value = null,
        array $args = null
    ) {
        $input = !empty($args['input']) ? $args['input'] : [];

        // Default pagination values
        $pageSize = !empty($input['page_size']) ? (int)$input['page_size'] : 10;
        $currentPage = !empty($input['current_page']) ? (int)$input['current_page'] : 1;
        $searchTerm = !empty($input['search']) ? $input['search'] : '';
        $sortOrders = !empty($input['sort_orders']) ? $input['sort_orders'] : [];

        // Validate pagination values
        $pageSize = ($pageSize > 0) ? $pageSize : 10;
        $currentPage = ($currentPage > 0) ? $currentPage : 1;

        // Create collection
        $collection = $this->collectionFactory->create();

        // Apply search filter if provided
        if (!empty($searchTerm)) {
            $collection->addFieldToFilter(
                ['title', 'content', 'author'],
                [
                    ['like' => '%' . $searchTerm . '%'],
                    ['like' => '%' . $searchTerm . '%'],
                    ['like' => '%' . $searchTerm . '%']
                ]
            );
        }

        // Get total count before pagination
        $totalCount = $collection->getSize();
        $totalPages = (int)ceil($totalCount / $pageSize);

        // Apply pagination
        $collection->setPageSize($pageSize);
        $collection->setCurPage($currentPage);

        // Apply sorting
        foreach($sortOrders as $field => $direction) {
            $collection->setOrder($field, $direction);
        }

        // Get items
        $items = $collection->getData();

        return [
            'blogs' => $items,
            'total_count' => $totalCount,
            'page_info' => [
                'current_page' => $currentPage,
                'page_size' => $pageSize,
                'total_pages' => $totalPages
            ]
        ];
    }
}
