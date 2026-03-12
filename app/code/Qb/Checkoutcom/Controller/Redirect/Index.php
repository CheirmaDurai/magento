<?php

namespace Qb\Checkoutcom\Controller\Redirect;

use Magento\Framework\App\Action\Action;
use Magento\Framework\App\Action\HttpGetActionInterface;
use Magento\Framework\App\Action\Context;
use Magento\Checkout\Model\Session;
use Qb\Checkoutcom\Model\PaymentTransactionFactory;
use Psr\Log\LoggerInterface;

class Index extends Action implements HttpGetActionInterface
{
    protected $checkoutSession;
    protected $paymentTransactionFactory;
    protected $logger;

    public function __construct(Context $context, Session $checkoutSession, PaymentTransactionFactory $paymentTransactionFactory, LoggerInterface $logger)
    {
        parent::__construct($context);
        $this->checkoutSession = $checkoutSession;
        $this->paymentTransactionFactory = $paymentTransactionFactory;
        $this->logger = $logger;
    }

    public function execute()
    {
        $order = $this->checkoutSession->getLastRealOrder();
        $orderIncrementId = $order->getIncrementId();
        $paymentModel = $this->paymentTransactionFactory->create();
        $paymentModel->load($orderIncrementId, 'order_increment_id');
        $responseData = $paymentModel->getResponseData() ? json_decode($paymentModel->getResponseData(), true) : null;
        if (!empty($responseData['_links']['redirect']['href'])) {
            $url = $responseData['_links']['redirect']['href'];
        } else {
            $url = '';
        }
        
        $order->setState(\Magento\Sales\Model\Order::STATE_PENDING_PAYMENT)
            ->setStatus(\Magento\Sales\Model\Order::STATE_PENDING_PAYMENT);

        $order->save();

        if (!empty($url)) {
            echo 'Redirecting to payment page... If you are not redirected automatically, click <a href="' . $url . '">here</a>.';
            return $this->resultRedirectFactory
                ->create()
                ->setUrl($url);
        }

        return $this->resultRedirectFactory
            ->create()
            ->setPath('checkout/cart');
    }
}
