<?php

namespace Qb\Checkoutcom\Gateway\Http\Client;

use Magento\Payment\Gateway\Http\ClientInterface;
use Magento\Payment\Gateway\Http\TransferInterface;
use Laminas\Http\Client;

class PaymentLink implements ClientInterface
{
    public function placeRequest(TransferInterface $transferObject)
    {
        $logger = \Magento\Framework\App\ObjectManager::getInstance()
            ->get(\Psr\Log\LoggerInterface::class);
        $logger->info('PaymentLink placeRequest called with body: ' . print_r($transferObject->getBody(), true));

        try {
            $client = new Client('https://y7ytkvrb.api.sandbox.checkout.com/payment-links');

            $client->setMethod('POST');
            $client->setHeaders([
                'Authorization' => 'Bearer sk_sbox_46fuyvf5kadamvm5gb27ixwwju7',
                'Content-Type' => 'application/json'
            ]);

            $client->setRawBody(json_encode($transferObject->getBody()));

            $response = $client->send();

            return json_decode($response->getBody(), true);
        } catch (\Exception $e) {
            $logger->info('PaymentLink placeRequest execption: ' . $e->getMessage(), true);
        }
    }
}
