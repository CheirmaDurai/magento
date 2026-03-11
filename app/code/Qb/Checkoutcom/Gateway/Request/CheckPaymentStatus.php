<?php

namespace Qb\Checkoutcom\Gateway\Request;

use Magento\Payment\Gateway\Request\BuilderInterface;
use Psr\Log\LoggerInterface;

class CheckPaymentStatus implements BuilderInterface
{
    protected $logger;

    public function __construct(LoggerInterface $logger)
    {
        $this->logger = $logger;
    }

    public function build(array $buildSubject)
    {
        $this->logger->info('CheckPaymentStatus request: ' . print_r($buildSubject, true));

        if (empty($buildSubject['payment_link_id'])) {
            throw new \InvalidArgumentException('Payment Link ID is required');
        }

        return [
            'payment_link_id' => $buildSubject['payment_link_id']
        ];
    }
}
