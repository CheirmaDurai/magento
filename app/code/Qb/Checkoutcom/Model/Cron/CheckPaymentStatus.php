<?php

namespace Qb\Checkoutcom\Model\Cron;

use Magento\Sales\Model\ResourceModel\Order\CollectionFactory as OrderCollectionFactory;
use Magento\Payment\Gateway\Command\CommandPoolInterface;
use Magento\Payment\Gateway\Command\CommandException;
use Psr\Log\LoggerInterface;
use Qb\Checkoutcom\Model\PaymentMethod\PaymentLink;
use Qb\Checkoutcom\Model\PaymentTransactionFactory;

class CheckPaymentStatus
{
    protected $orderCollectionFactory;
    protected $commandPool;
    protected $paymentTransactionFactory;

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
        CommandPoolInterface $commandPool,
        PaymentTransactionFactory $paymentTransactionFactory
    ) {
        $this->orderCollectionFactory = $orderCollectionFactory;
        $this->logger = $logger;
        $this->commandPool = $commandPool;
        $this->paymentTransactionFactory = $paymentTransactionFactory;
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
            $paymentModel = $this->paymentTransactionFactory->create();
            $payment = $paymentModel->load($order->getIncrementId(), 'order_increment_id');
            $paymentLinkId = $payment->getData('payment_link_id');
            $this->logger->info("payment data: " . json_encode($payment->getData()));
            $this->logger->info("Processing order Increment ID: " . $order->getIncrementId());

            try {
                $this->commandPool->get('check_payment_status')->execute(
                    ['payment_link_id' => $paymentLinkId]
                );
            } catch (CommandException $e) {
                $this->logger->error('CommandException occurred while getting the details of checkout.com payment link: ' . $e->getMessage());
            }
        }
    }
}
