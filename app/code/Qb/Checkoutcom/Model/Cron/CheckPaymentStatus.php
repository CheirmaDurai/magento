<?php

namespace Qb\Checkoutcom\Model\Cron;

use Magento\Sales\Model\ResourceModel\Order\CollectionFactory as OrderCollectionFactory;
use Magento\Payment\Gateway\Command\CommandManagerInterface;
use Magento\Payment\Gateway\Command\CommandPool;
use Magento\Payment\Gateway\Command\CommandPoolInterface;
use Magento\Payment\Model\Method\Adapter;
use Psr\Log\LoggerInterface;
use Qb\Checkoutcom\Model\PaymentMethod\PaymentLink;

use Magento\Framework\Event\ManagerInterface;
use Magento\Framework\Exception\LocalizedException;
use Magento\Payment\Gateway\Config\ValueHandlerPool;
use Magento\Payment\Gateway\Data\PaymentDataObjectFactory;
use Magento\Payment\Gateway\Validator\ValidatorPoolInterface;

class CheckPaymentStatus extends Adapter
{
    protected $_formBlockType = \Magento\Payment\Block\Form\Cc::class;
    protected $_infoBlockType = \Magento\Payment\Block\Info::class;
    protected $orderCollectionFactory;
    protected $commandManager;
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
    /*public function __construct(
        OrderCollectionFactory $orderCollectionFactory,
        LoggerInterface $logger,
        CommandPoolInterface $commandPool,
        ?CommandManagerInterface $commandManager
    ) {
        $this->orderCollectionFactory = $orderCollectionFactory;
        $this->logger = $logger;
        $this->commandManager = $commandManager;
        $this->commandPool = $commandPool;
    }*/

    public function __construct(
        ManagerInterface $eventManager,
        ValueHandlerPool $valueHandlerPool,
        PaymentDataObjectFactory $paymentDataObjectFactory,
        OrderCollectionFactory $orderCollectionFactory,
        ?CommandPoolInterface $commandPool = null,
        ?ValidatorPoolInterface $validatorPool = null,
        ?CommandManagerInterface $commandExecutor = null,
        ?LoggerInterface $logger = null
    ) {
        $this->logger = $logger;
        $this->orderCollectionFactory = $orderCollectionFactory;
        $this->commandManager = $commandExecutor;
        $this->commandPool = $commandPool;
        return parent::__construct(
            $eventManager,
            $valueHandlerPool,
            $paymentDataObjectFactory,
            PaymentLink::METHOD_CODE,
            $this->_formBlockType,
            $this->_infoBlockType,
            $commandPool,
            $validatorPool,
            $commandExecutor,
            $logger
        );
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
                $result = $this->commandPool->get('check_payment_status')->execute(
                    ['payment_id' => $paymentId]
                );
                #$result = $this->commandManager->executeByCode('check_payment_status', null, ['payment_id' => $paymentId]);
                $this->logger->info(print_r($result, true));
                // Process the result returned by the command's response handler/validator
                return $result;
            } catch (\Magento\Payment\Gateway\Command\CommandException $e) {
                // Handle exceptions (e.g., API errors, validation failures)
                // Log the error or display a message
            }
        }
    }
}
