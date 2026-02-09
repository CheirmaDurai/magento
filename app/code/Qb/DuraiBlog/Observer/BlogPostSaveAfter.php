<?php
namespace Qb\DuraiBlog\Observer;

use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Psr\Log\LoggerInterface;
use Qb\DuraiBlog\Api\NotificationInterface;

class BlogPostSaveAfter implements ObserverInterface
{
    protected $logger;
    protected $notification;

    public function __construct(LoggerInterface $logger, NotificationInterface $notification)
    {
        $this->logger = $logger;
        $this->notification = $notification;
    }

    public function execute(Observer $observer)
    {
        $postModel = $observer->getData('post_model');
        $message = $this->notification->render($postModel);
        if ($this->notification->sendNotification($message)) {
            $this->logger->info('Notification sent successfully.');
        } else {
            $this->logger->error('Failed to send notification.');
        }
    }
}
