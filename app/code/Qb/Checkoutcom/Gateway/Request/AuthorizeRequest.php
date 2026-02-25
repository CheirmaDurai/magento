<?php

namespace Qb\Checkoutcom\Gateway\Request;

use Magento\Payment\Gateway\Request\BuilderInterface;

class AuthorizeRequest implements BuilderInterface
{
    public function build(array $buildSubject)
    {
        $paymentDO = $buildSubject['payment'];
        $order = $paymentDO->getOrder();

        return [
            'amount' => (int)($order->getGrandTotalAmount() * 100),
            'currency' => $order->getCurrencyCode(),
            'reference' => $order->getOrderIncrementId(),
            'description' => 'Magento Order #' . $order->getOrderIncrementId(),
        ];
    }
}
