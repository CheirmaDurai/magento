<?php
namespace Qb\Checkoutcom\Model\Payment;

use Magento\Payment\Model\Method\AbstractMethod;
use Magento\Payment\Model\Method\Adapter;
use Magento\Framework\Exception\LocalizedException;

class PaymentLink extends AbstractMethod
{
    protected $_code = 'qb_checkoutcom_payment_link';
}

