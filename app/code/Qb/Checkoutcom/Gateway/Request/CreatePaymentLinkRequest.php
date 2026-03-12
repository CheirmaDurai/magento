<?php

namespace Qb\Checkoutcom\Gateway\Request;

use Magento\Payment\Gateway\Request\BuilderInterface;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Store\Model\ScopeInterface;
use Magento\Framework\Encryption\EncryptorInterface;
use Psr\Log\LoggerInterface;
use Qb\Checkoutcom\Model\PaymentMethod\PaymentLink;

class CreatePaymentLinkRequest implements BuilderInterface
{
    const XML_PATH_3D_SECURE = 'payment/' . PaymentLink::METHOD_CODE . '/3d_secure_authentication';
    const XML_PATH_PROCESSING_CHANNEL_ID = 'payment/' . PaymentLink::METHOD_CODE . '/processing_channel_id';

    protected $scopeConfig;
    protected $encryptor;
    protected $logger;

    public function __construct(
        ScopeConfigInterface $scopeConfig,
        EncryptorInterface $encryptor,
        LoggerInterface $logger
    )
    {
        $this->scopeConfig = $scopeConfig;
        $this->encryptor = $encryptor;
        $this->logger = $logger;
    }

    public function build(array $buildSubject)
    {
        $paymentDO = $buildSubject['payment'];

        // Magento\Sales\Model\Order
        $order = $paymentDO->getOrder();

        // Magento\Payment\Gateway\Data\Order\AddressAdapter
        $billingAddress = $order->getBillingAddress();

        $processingChannelId = $this->encryptor->decrypt($this->scopeConfig->getValue(self::XML_PATH_PROCESSING_CHANNEL_ID, ScopeInterface::SCOPE_STORE));
        $threeDSecure = $this->scopeConfig->getValue(self::XML_PATH_3D_SECURE, ScopeInterface::SCOPE_STORE);

        return [
            "processing_channel_id" => $processingChannelId,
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
            'metadata' => [
                'order_id' => $order->getOrderIncrementId(),
            ],
            "3ds" => [
                "enabled" => $threeDSecure === '1' ? true : false,
            ],
            'return_url' => 'https://magento.ddev.site/index.php/checkout/onepage/success/',
        ];
    }
}
