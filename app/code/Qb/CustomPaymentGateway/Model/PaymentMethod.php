<?php
namespace Qb\CustomPaymentGateway\Model;

use Magento\Payment\Model\Method\AbstractMethod;

class PaymentMethod extends AbstractMethod
{
    const PAYMENT_METHOD_CODE = 'qb_custompaymentgateway';

    protected $_code = self::PAYMENT_METHOD_CODE;

    protected $_isOffline = true; // or false for online methods
}
