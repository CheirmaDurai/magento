<?php
namespace Qb\DuraiBlog\Api;

use Qb\DuraiBlog\Model\Blog;

interface NotificationInterface
{
    /**
     * Render the notification for a specific blog post
     *
     * @param Blog $blog
     * @return string
     */
    public function render(Blog $blog);

    /**
     * Send notification
     *
     * @param string $message
     * @return bool
     */
    public function sendNotification($message);
}
