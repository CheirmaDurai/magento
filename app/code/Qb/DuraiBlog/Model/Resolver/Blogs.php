<?php

namespace Qb\DuraiBlog\Model\Resolver;

use Magento\Framework\GraphQl\Query\ResolverInterface;
use Magento\Framework\GraphQl\Config\Element\Field;
use Magento\Framework\GraphQl\Schema\Type\ResolveInfo;
use Magento\Framework\GraphQl\Exception\GraphQlAuthorizationException;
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
     * Resolve blog details
     *
     * @param Field $field
     * @param mixed $context
     * @param ResolveInfo $info
     * @param array|null $value
     * @param array|null $args
     * @return array
     * @throws GraphQlAuthorizationException
     */
    public function resolve(
        Field $field,
        $context,
        ResolveInfo $info,
        array $value = null,
        array $args = null
    ) {
        $blogData = $this->collectionFactory->create()->getData();
        return $blogData;
    }
}
