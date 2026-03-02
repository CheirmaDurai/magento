<?php
namespace Qb\Checkoutcom\Model\PaymentMethod;

use Magento\Framework\Event\ManagerInterface;
use Magento\Payment\Model\Method\Adapter;
use Magento\Framework\Exception\LocalizedException;
use Magento\Payment\Gateway\Config\ValueHandlerPool;
use Magento\Payment\Gateway\Data\PaymentDataObjectFactory;
use Magento\Payment\Gateway\Command\CommandPoolInterface;
use Magento\Payment\Gateway\Validator\ValidatorPoolInterface;
use Magento\Payment\Gateway\Command\CommandManagerInterface;
use Psr\Log\LoggerInterface;

class PaymentLink extends Adapter
{
    const METHOD_CODE = 'qb_checkoutcom_payment_link';
    protected $_formBlockType = \Magento\Payment\Block\Form\Cc::class;
    protected $_infoBlockType = \Magento\Payment\Block\Info::class;
    protected $_valueHandlerPool;
    protected $_validatorPool;
    protected $_commandPool;
    protected $logger;

    public function __construct(
        ManagerInterface $eventManager,
        ValueHandlerPool $valueHandlerPool,
        PaymentDataObjectFactory $paymentDataObjectFactory,
        //$code,
        //$formBlockType,
        //$infoBlockType,
        ?CommandPoolInterface $commandPool = null,
        ?ValidatorPoolInterface $validatorPool = null,
        ?CommandManagerInterface $commandExecutor = null,
        ?LoggerInterface $logger = null
    ) {
        $this->logger = $logger;
        return parent::__construct(
            $eventManager,
            $valueHandlerPool,
            $paymentDataObjectFactory,
            self::METHOD_CODE,
            $this->_formBlockType,
            $this->_infoBlockType,
            $commandPool,
            $validatorPool,
            $commandExecutor,
            $logger
        );
    }
}

