<?php
namespace Qb\DuraiBlog\Api;

use Magento\Framework\Api\SearchCriteriaInterface;
use Qb\DuraiBlog\Api\Data\BlogInterface;

interface BlogRepositoryInterface
{
    /**
     * Save blog
     *
     * @param \Qb\DuraiBlog\Api\Data\BlogInterface $blog
     * @return \Qb\DuraiBlog\Api\Data\BlogInterface
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function save(BlogInterface $blog);

    /**
     * Get blog by ID
     *
     * @param int $id
     * @return \Qb\DuraiBlog\Api\Data\BlogInterface
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     */
    public function getById($id);

    /**
     * Retrieve blogs matching the specified criteria
     *
     * @return \Qb\DuraiBlog\Api\Data\BlogSearchResultsInterface
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function getList();

    /**
     * Delete blog
     *
     * @param \Qb\DuraiBlog\Api\Data\BlogInterface $blog
     * @return bool true on success
     * @throws \Magento\Framework\Exception\StateException
     */
    public function delete(BlogInterface $blog);

    /**
     * Delete blog by ID
     *
     * @param int $id
     * @return bool true on success
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     * @throws \Magento\Framework\Exception\StateException
     */
    public function deleteById($id);
}
