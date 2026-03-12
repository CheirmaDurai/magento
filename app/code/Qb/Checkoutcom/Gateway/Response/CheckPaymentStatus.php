<?php

namespace Qb\Checkoutcom\Gateway\Response;

use Magento\Sales\Model\OrderFactory;
use Magento\Sales\Model\Service\InvoiceService;
use Magento\Framework\DB\TransactionFactory;
use Magento\Payment\Gateway\Response\HandlerInterface;
use Psr\Log\LoggerInterface;
use Qb\Checkoutcom\Model\PaymentTransactionFactory;

class CheckPaymentStatus implements HandlerInterface
{
    protected $orderFactory;
    protected $invoiceService;
    protected $transactionFactory;
    protected $logger;
    protected $paymentTransactionFactory;

    public function __construct(
        OrderFactory $orderFactory,
        InvoiceService $invoiceService,
        TransactionFactory $transactionFactory,
        LoggerInterface $logger,
        PaymentTransactionFactory $paymentTransactionFactory
    )
    {
        $this->orderFactory = $orderFactory;
        $this->invoiceService = $invoiceService;
        $this->transactionFactory = $transactionFactory;
        $this->logger = $logger;
        $this->paymentTransactionFactory = $paymentTransactionFactory;
    }

    public function handle(array $handlingSubject, array $response)
    {
        $this->logger->info('CheckPaymentStatus response: ' . print_r($response, true));
        if (!empty($response['error'])) {
            $this->logger->error('Error in CheckPaymentStatus response: ' . $response['error']);
            return;
        }

        $orderIncrementId = $response['reference'] ?? null;
        $paymentModel = $this->paymentTransactionFactory->create();
        $paymentModel->setData([
            'order_increment_id' => $orderIncrementId,
            'payment_link_id' => $response['id'] ?? null,
            'request_data' => json_encode($handlingSubject),
            'response_data' => json_encode($response),
            'comment' => 'Payment link details by ID ' . ($response['id'] ?? 'N/A') . ': ',
        ]);
        $paymentModel->save();

        $checkoutComStatus = $response['status'] ?? null;
        $order = $this->orderFactory->create()
            ->loadByIncrementId($orderIncrementId, 'increment_id');

        switch (strtolower($checkoutComStatus)) {
            case 'payment received':
                $order->setState(\Magento\Sales\Model\Order::STATE_PROCESSING)
                    ->setStatus(\Magento\Sales\Model\Order::STATE_PROCESSING);

                if ($order->canInvoice()) {
                    $invoice = $this->invoiceService->prepareInvoice($order);
                    $invoice->setRequestedCaptureCase(\Magento\Sales\Model\Order\Invoice::CAPTURE_ONLINE); // Or CAPTURE_OFFLINE
                    $invoice->register();
                    $invoice->pay();
                    $invoice->save();

                    $orderStatusHistoryComment = $order->addStatusHistoryComment(
                        __('Customer not notified about invoice #%1.', $invoice->getIncrementId())
                    )
                    ->setIsCustomerNotified(false);
                } else {
                    $orderStatusHistoryComment = $order->addStatusHistoryComment(
                        __('Invoice generation is not allowed for this order.')
                    )
                    ->setIsCustomerNotified(false);
                }
                break;

            case 'expired':
                $order->setState(\Magento\Sales\Model\Order::STATE_CANCELED)
                    ->setStatus(\Magento\Sales\Model\Order::STATE_CANCELED);

                $orderStatusHistoryComment = $order->addStatusHistoryComment(
                    __('Checkout.com payment link with an id %1 has expired. Hence order has been canceled.', $response['id'])
                )
                ->setIsCustomerNotified(false);
                break;
            default:
                $this->logger->info('Payment status is "' . $checkoutComStatus . '". No action will be taken for an order with increment ID: ' . $orderIncrementId);
                return;
        }

        $transaction = $this->transactionFactory->create()
            ->addObject($orderStatusHistoryComment)
            ->addObject($order);
        $transaction->save();
    }
}
