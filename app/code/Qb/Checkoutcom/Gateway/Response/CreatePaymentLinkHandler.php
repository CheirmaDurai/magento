<?php

namespace Qb\Checkoutcom\Gateway\Response;

use Magento\Payment\Gateway\Response\HandlerInterface;
use Qb\Checkoutcom\Model\PaymentTransactionFactory;

class CreatePaymentLinkHandler implements HandlerInterface
{
    protected $paymentTransactionFactory;

    public function __construct(
        PaymentTransactionFactory $paymentTransactionFactory
    ) {
        $this->paymentTransactionFactory = $paymentTransactionFactory;
    }

    public function handle(array $handlingSubject, array $response)
    {
        $logger = \Magento\Framework\App\ObjectManager::getInstance()
            ->get(\Psr\Log\LoggerInterface::class);
        $logger->info('CreatePaymentLinkHandler response: ' . print_r($response, true));

        $paymentDO = $handlingSubject['payment'];
        $payment = $paymentDO->getPayment();

        //$logger->info('Payment data: ' . print_r($payment->getData(), true));

        if (!empty($response)) {
            $paymentModel = $this->paymentTransactionFactory->create();
            $paymentModel->setData([
                'order_id' => $payment->getOrder()->getId(),
                'order_increment_id' => $payment->getOrder()->getIncrementId(),
                'payment_link_id' => $response['id'] ?? null,
                'request_data' => json_encode($handlingSubject),
                'response_data' => json_encode($response),
                'comment' => 'Payment link created with ID: ' . ($response['id'] ?? 'N/A'),
            ]);
            $paymentModel->save();
        }
    }
}
