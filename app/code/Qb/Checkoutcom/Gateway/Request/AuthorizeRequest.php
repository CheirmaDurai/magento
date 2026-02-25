<?php

namespace Qb\Checkoutcom\Gateway\Request;

use Magento\Payment\Gateway\Request\BuilderInterface;

class AuthorizeRequest implements BuilderInterface
{
    public function build(array $buildSubject)
    {
        $paymentDO = $buildSubject['payment'];
        $order = $paymentDO->getOrder();

        // Magento\Payment\Gateway\Data\Order\AddressAdapter
        $billingAddress = $order->getBillingAddress();

        $logger = \Magento\Framework\App\ObjectManager::getInstance()
            ->get(\Psr\Log\LoggerInterface::class);
        $logger->info('PaymentLink placeRequest called with body: ' . print_r($billingAddress, true));

        return [
            "processing_channel_id" => "pc_7q5rxfuont2u7fkvpg63i3wvpa",
            'amount' => (int)($order->getGrandTotalAmount() * 100),
            'currency' => $order->getCurrencyCode(),
            'reference' => $order->getOrderIncrementId(),
            'description' => 'Magento Order #' . $order->getOrderIncrementId(),
            'billing' => [
                'address' => [
                    "country" => $billingAddress->getCountryId(),
                ],
            ],
            // @todo: change the return URL to a controller that will handle the response and redirect to the success page
            'return_url' => 'https://magento.ddev.site/index.php/checkout/onepage/success/',
        ];
    }
}
