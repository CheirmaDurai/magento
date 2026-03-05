<?php

namespace Qb\Checkoutcom\Model\Cron;

use Psr\Log\LoggerInterface;

class ProcessWebhookData
{
    /**
     * @var LoggerInterface
     */
    protected $logger;

    /**
     * Constructor
     *
     * @param LoggerInterface $logger
     */
    public function __construct(
        LoggerInterface $logger
    ) {
        $this->logger = $logger;
    }

    /**
     * Execute the cron
     *
     * @return void
     */
    public function execute()
    {
        $this->logger->info("Qb_Checkoutcom cron job executed: Processing webhook data.");
        // Add your custom logic here
        // For example, process pending webhook data, retry failed payments, etc.
    }
}
