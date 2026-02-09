<?php
namespace Qb\DuraiBlog\Model\Api;

use Magento\Framework\Exception\CouldNotDeleteException;
use Magento\Framework\Exception\CouldNotSaveException;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\Event\ManagerInterface as MagentoEventManager;
use Qb\DuraiBlog\Api\BlogRepositoryInterface;
use Qb\DuraiBlog\Api\Data\BlogInterface;
use Qb\DuraiBlog\Model\ResourceModel\Blog as ResourceBlog;
use Qb\DuraiBlog\Model\ResourceModel\Blog\CollectionFactory;
use Qb\DuraiBlog\Model\BlogFactory;

class BlogRepository implements BlogRepositoryInterface
{
    /**
     * @var ResourceBlog
     */
    protected $resource;

    /**
     * @var BlogFactory
     */
    protected $blogFactory;

    /**
     * @var CollectionFactory
     */
    protected $collectionFactory;

    /**
     * @var MagentoEventManager
     */
    protected $eventManager;

    /**
     * @param ResourceBlog $resource
     * @param BlogFactory $blogFactory
     * @param CollectionFactory $collectionFactory
     */
    public function __construct(
        ResourceBlog $resource,
        BlogFactory $blogFactory,
        CollectionFactory $collectionFactory,
        MagentoEventManager $eventManager
    ) {
        $this->resource = $resource;
        $this->blogFactory = $blogFactory;
        $this->collectionFactory = $collectionFactory;
        $this->eventManager = $eventManager;
    }

    /**
     * Save blog
     *
     * @param BlogInterface $blog
     * @return BlogInterface
     * @throws CouldNotSaveException
     */
    public function save(BlogInterface $blog)
    {
        try {
            if ($blog->getId() && $this->getById($blog->getId())) {
                $blog->setUpdatedAt(date('Y-m-d H:i:s'));
            }

            $this->resource->save($blog);

            $this->eventManager->dispatch(
                'Qb_durai_blog_post_save_after',
                ['post_model' => $blog]
            );
        } catch (\Exception $e) {
            throw new CouldNotSaveException(__($e->getMessage()));
        }
        return $blog;
    }

    /**
     * Get blog by ID
     *
     * @param int $id
     * @return BlogInterface
     * @throws NoSuchEntityException
     */
    public function getById($id)
    {
        $blog = $this->blogFactory->create();
        $this->resource->load($blog, $id);
        if (!$blog->getId()) {
            throw new NoSuchEntityException(__('Blog with id "%1" does not exist.', $id));
        }

        return $blog;
    }

    /**
     * Retrieve all blogs
     *
     * @return BlogSearchResultsInterface
     */
    public function getList()
    {
        $collection = $this->collectionFactory->create();
        return $collection->getData();
    }

    /**
     * Delete blog
     *
     * @param BlogInterface $blog
     * @return bool
     * @throws CouldNotDeleteException
     */
    public function delete(BlogInterface $blog)
    {
        try {
            $this->resource->delete($blog);
        } catch (\Exception $e) {
            throw new CouldNotDeleteException(__($e->getMessage()));
        }
        return true;
    }

    /**
     * Delete blog by ID
     *
     * @param int $id
     * @return bool
     * @throws NoSuchEntityException
     * @throws CouldNotDeleteException
     */
    public function deleteById($id)
    {
        return $this->delete($this->getById($id));
    }
}
