<?php
namespace Qb\DuraiBlog\Observer;

use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Psr\Log\LoggerInterface;

class BlogPostSaveAfter implements ObserverInterface
{
    protected $logger;

    public function __construct(LoggerInterface $logger)
    {
        $this->logger = $logger;
    }

    public function execute(Observer $observer)
    {
        $postModel = $observer->getData('post_model');
        $type = $observer->getData('type');
        $this->logger->info('Blog Post Model: ' . print_r($postModel, true));
        $this->logger->info('Blog Post Type: ' . $type);
    }
}
