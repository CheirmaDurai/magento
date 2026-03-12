<?php

namespace Qb\Checkoutcom\Model\ResourceModel;

use Magento\Framework\Model\ResourceModel\Db\AbstractDb;

class PaymentTransaction extends AbstractDb
{
    protected function _construct()
    {
        $this->_init('qb_checkoutcom_payment_transaction', 'id');
    }
}
