<?php

namespace Qb\Checkoutcom\Model\ResourceModel\Payment;

use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;

class Collection extends AbstractCollection
{
    protected function _construct()
    {
        $this->_init(
            \Qb\Checkoutcom\Model\PaymentTransaction::class,
            \Qb\Checkoutcom\Model\ResourceModel\PaymentTransaction::class
        );
    }
}
