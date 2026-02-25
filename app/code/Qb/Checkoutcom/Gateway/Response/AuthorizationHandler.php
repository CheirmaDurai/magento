<?php

namespace Qb\Checkoutcom\Gateway\Response;

use Magento\Payment\Gateway\Response\HandlerInterface;

class AuthorizationHandler implements HandlerInterface
{
    public function handle(array $handlingSubject, array $response)
    {
        $logger = \Magento\Framework\App\ObjectManager::getInstance()
            ->get(\Psr\Log\LoggerInterface::class);
        $logger->info('AuthorizationHandler response: ' . print_r($response, true));

        $paymentDO = $handlingSubject['payment'];
        $payment = $paymentDO->getPayment();

        //$logger->info('Payment data: ' . print_r($payment->getData(), true));

        if (isset($response['link'])) {
            $payment->setAdditionalInformation(
                'checkout_redirect_url',
                $response['link']
            );
        }
    }
}
