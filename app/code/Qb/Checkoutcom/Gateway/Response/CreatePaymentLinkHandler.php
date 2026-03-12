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
        $paymentDO = $handlingSubject['payment'];
        $payment = $paymentDO->getPayment();

        $responseData = $response['response'] ?? [];
        if (!empty($responseData)) {
            $paymentModel = $this->paymentTransactionFactory->create();
            $paymentModel->setData([
                'order_id' => $payment->getOrder()->getId(),
                'order_increment_id' => $payment->getOrder()->getIncrementId(),
                'payment_link_id' => $responseData['id'] ?? null,
                'request_data' => json_encode($response['request'] ?? []),
                'response_data' => json_encode($responseData),
                'comment' => 'Payment link created with ID: ' . ($responseData['id'] ?? 'N/A'),
            ]);
            $paymentModel->save();
        }
    }
}
