<?php

namespace Qb\Checkoutcom\Gateway\Response;

use Magento\Payment\Gateway\Response\HandlerInterface;
use Psr\Log\LoggerInterface;

class CheckPaymentStatus implements HandlerInterface
{
    protected $logger;

    public function __construct(LoggerInterface $logger)
    {
        $this->logger = $logger;
    }

    public function handle(array $handlingSubject, array $response)
    {
        $this->logger->info('CheckPaymentStatus response: ' . print_r($response, true));

        // Handle the response, e.g., update payment status based on the response
        // This would depend on the specific logic needed.
    }
}
