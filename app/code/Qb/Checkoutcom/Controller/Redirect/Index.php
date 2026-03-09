<?php

namespace Qb\Checkoutcom\Controller\Redirect;

use Magento\Framework\App\Action\Action;
use Magento\Framework\App\Action\HttpGetActionInterface;
use Magento\Framework\App\Action\Context;
use Magento\Checkout\Model\Session;

class Index extends Action implements HttpGetActionInterface
{
    protected $checkoutSession;

    public function __construct(Context $context, Session $checkoutSession)
    {
        parent::__construct($context);
        $this->checkoutSession = $checkoutSession;
    }

    public function execute()
    {
        $order = $this->checkoutSession->getLastRealOrder();
        $order->setState(\Magento\Sales\Model\Order::STATE_PENDING_PAYMENT)
            ->setStatus(\Magento\Sales\Model\Order::STATE_PENDING_PAYMENT);

        $order->save();

        $checkoutResponse = $order->getPayment()->getAdditionalInformation('checkoutcom_payment_link_response');

        if (isset($checkoutResponse['_links']['redirect']['href'])) {
            $url = $checkoutResponse['_links']['redirect']['href'];
        } else {
            $url = '';
        }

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
