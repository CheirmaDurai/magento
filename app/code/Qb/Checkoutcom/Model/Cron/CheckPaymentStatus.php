<?php

namespace Qb\Checkoutcom\Model\Cron;

use Magento\Sales\Model\ResourceModel\Order\CollectionFactory as OrderCollectionFactory;
use Magento\Payment\Gateway\Command\CommandPoolInterface;
use Psr\Log\LoggerInterface;
use Qb\Checkoutcom\Model\PaymentMethod\PaymentLink;

class CheckPaymentStatus
{
    protected $orderCollectionFactory;
    protected $commandPool;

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
        OrderCollectionFactory $orderCollectionFactory,
        LoggerInterface $logger,
        CommandPoolInterface $commandPool
    ) {
        $this->orderCollectionFactory = $orderCollectionFactory;
        $this->logger = $logger;
        $this->commandPool = $commandPool;
    }

    /**
     * Execute the cron
     *
     * @return void
     */
    public function execute()
    {
        $this->logger->info("Qb_Checkoutcom cron job executed: Processing webhook data.");

        $orders = $this->orderCollectionFactory->create()
            ->addFieldToFilter('status', 'pending_payment')
            ->addFieldToSelect('*');

        $orders->getSelect()
            ->join(
                ['sop' => 'sales_order_payment'], // Alias 'sop' for sales_order_payment
                'main_table.entity_id = sop.parent_id', // Join condition
                ['method', 'additional_information'] // Select method and additional_information from sales_order_payment
            )
            ->where('sop.method = ?', PaymentLink::METHOD_CODE) // Filter by the specific payment method code
            ->limit(1);
        $this->logger->info("Found " . count($orders) . " pending orders with payment method " . PaymentLink::METHOD_CODE);

        foreach ($orders as $order) {
            $additionalInfo = json_decode($order->getData('additional_information'), true);
            $paymentId = $additionalInfo['checkoutcom_payment_link_response']['id'] ?? null;
            $this->logger->info("Processing order ID: " . $order->getId());
            $this->logger->info("Processing order Increment ID: " . $order->getIncrementId());
            $this->logger->info("Payment Id: " . $paymentId);

            try {
                $this->commandPool->get('check_payment_status')->execute(
                    ['payment_id' => $paymentId]
                );
            } catch (\Magento\Payment\Gateway\Command\CommandException $e) {
                // Handle exceptions (e.g., API errors, validation failures)
                // Log the error or display a message
            }
        }
    }
}
