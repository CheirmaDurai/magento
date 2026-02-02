<?php
namespace Qb\DuraiBlog\Observer;

use Qb\DuraiBlog\Api\NotificationInterface;
use Psr\Log\LoggerInterface;
use Qb\DuraiBlog\Model\Blog;

class EmailNotification implements NotificationInterface
{
    protected $logger;

    public function __construct(LoggerInterface $logger)
    {
        $this->logger = $logger;
    }

    public function render(Blog $blog): string
    {
        $message = $blog->getTitle() . ' has been ';
        $message .= !empty($blog->getUpdatedAt()) ? 'updated.' : 'created.';
        $message .= " Author: ". $blog->getAuthor();

        return $message;
    }

    public function sendNotification($message)
    {
        // Log the notification message (this is just a placeholder)
        $this->logger->info("Email Notification sent: " . $message);
        return true;
    }
}
