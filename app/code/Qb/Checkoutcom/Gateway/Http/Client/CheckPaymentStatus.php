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

class CheckPaymentStatus implements ClientInterface
{
    const PAYMENT_LINK_DETAILS_PATH = 'payment-links';
    //https://{prefix}.api.sandbox.checkout.com/payment-links/{id}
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

        $body = $transferObject->getBody();
        $paymentId = $body['payment_id'];

        $this->logger->info('Checking payment status for ID: ' . $paymentId);

        try {
            $apiUrl .= self::PAYMENT_LINK_DETAILS_PATH . '/' . $paymentId;
            $this->client->setUri($apiUrl);
            $this->logger->error('CheckPaymentStatus URL: ' . $apiUrl);

            $this->client->setMethod('GET');
            $this->client->setHeaders([
                'Authorization' => 'Bearer ' . $apiKey,
                'Content-Type' => 'application/json'
            ]);

            $response = $this->client->send();

            return json_decode($response->getBody(), true);
        } catch (\Exception $e) {
            $this->logger->error('CheckPaymentStatus placeRequest exception: ' . $e->getMessage());
            return ['error' => $e->getMessage()];
        }
    }
}
