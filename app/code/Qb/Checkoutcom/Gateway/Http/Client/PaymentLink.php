<?php

namespace Qb\Checkoutcom\Gateway\Http\Client;

use Magento\Payment\Gateway\Http\ClientInterface;
use Magento\Payment\Gateway\Http\TransferInterface;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Store\Model\ScopeInterface;
use Magento\Framework\Encryption\EncryptorInterface;
use Psr\Log\LoggerInterface;
use Laminas\Http\Client;
use Qb\Checkoutcom\Model\PaymentMethod\PaymentLink as PaymentLinkMethod;

class PaymentLink implements ClientInterface
{
    const PAYMENT_LINK_ENDPOINT = 'payment-links';
    const XML_PATH_API_URL = 'payment/' . PaymentLinkMethod::METHOD_CODE . '/api_endpoint';
    const XML_PATH_API_KEY = 'payment/' . PaymentLinkMethod::METHOD_CODE . '/secret_api_key';

    protected $client;
    protected $scopeConfig;
    protected $encryptor;
    protected $logger;

    public function __construct(
        Client $client,
        ScopeConfigInterface $scopeConfig,
        EncryptorInterface $encryptor,
        LoggerInterface $logger
    ) {
        $this->client = $client;
        $this->scopeConfig = $scopeConfig;
        $this->encryptor = $encryptor;
        $this->logger = $logger;
    }

    public function placeRequest(TransferInterface $transferObject)
    {
        $apiUrl = $this->scopeConfig->getValue(self::XML_PATH_API_URL, ScopeInterface::SCOPE_STORE);
        $apiKey = $this->encryptor->decrypt($this->scopeConfig->getValue(self::XML_PATH_API_KEY, ScopeInterface::SCOPE_STORE));

        try {
            $apiUrl .= self::PAYMENT_LINK_ENDPOINT;
            $this->client->setUri($apiUrl);

            $this->client->setMethod('POST');
            $this->client->setHeaders([
                'Authorization' => 'Bearer ' . $apiKey,
                'Content-Type' => 'application/json'
            ]);

            $this->client->setRawBody(json_encode($transferObject->getBody()));
            $this->logger->info('CreatePaymentLink link API URL: ' . $apiUrl);
            $this->logger->info('CreatePaymentLink request body: ' . print_r($transferObject->getBody(), true));
            $response = $this->client->send();

            return [
                'request' => $transferObject->getBody(),
                'response' => json_decode($response->getBody(), true),
            ];
        } catch (\Exception $e) {
            $this->logger->error('CreatePaymentLink placeRequest execption: ' . $e->getMessage());
        }
    }
}
