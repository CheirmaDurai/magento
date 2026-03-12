<?php

namespace Qb\Checkoutcom\Model;

use Magento\Framework\Model\AbstractModel;
use Qb\Checkoutcom\Model\ResourceModel\PaymentTransaction as PaymentTransactionResourceModel;

class PaymentTransaction extends AbstractModel
{
    protected function _construct()
    {
        $this->_init(PaymentTransactionResourceModel::class);
    }
}
