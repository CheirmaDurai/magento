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
