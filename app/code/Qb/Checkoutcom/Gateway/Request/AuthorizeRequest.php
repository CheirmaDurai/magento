<?php

namespace Qb\Checkoutcom\Gateway\Request;

use Magento\Payment\Gateway\Request\BuilderInterface;

class AuthorizeRequest implements BuilderInterface
{
    public function build(array $buildSubject)
    {
        $paymentDO = $buildSubject['payment'];

        // Magento\Sales\Model\Order
        $order = $paymentDO->getOrder();

        // Magento\Payment\Gateway\Data\Order\AddressAdapter
        $billingAddress = $order->getBillingAddress();

        return [
            "processing_channel_id" => "pc_7q5rxfuont2u7fkvpg63i3wvpa",
            'amount' => (int)($order->getGrandTotalAmount() * 100),
            'currency' => $order->getCurrencyCode(),
            'reference' => $order->getOrderIncrementId(),
            'description' => 'Magento Order #' . $order->getOrderIncrementId(),
            'display_name' => "Your order #" . $order->getOrderIncrementId(),
            'billing' => [
                'address' => [
                    "country" => $billingAddress->getCountryId(),
                ],
            ],
            "customer" => [
                "name" => $billingAddress->getFirstname() . ' ' . $billingAddress->getLastname(),
                "email" => $billingAddress->getEmail(),
            ],
            "3ds" => [
                "enabled" => false,
            ],
            'return_url' => 'https://magento.ddev.site/index.php/checkout/onepage/success/',
        ];
    }
}
