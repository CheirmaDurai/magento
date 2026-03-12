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
    protected $paymentDataObjectFactory;
    protected $commandPool;
    protected $logger;

    public function __construct(
        ManagerInterface $eventManager,
        ValueHandlerPool $valueHandlerPool,
        PaymentDataObjectFactory $paymentDataObjectFactory,
        ?CommandPoolInterface $commandPool = null,
        ?ValidatorPoolInterface $validatorPool = null,
        ?CommandManagerInterface $commandExecutor = null,
        ?LoggerInterface $logger = null
    ) {
        $this->paymentDataObjectFactory = $paymentDataObjectFactory;
        $this->commandPool = $commandPool;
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

    public function initialize($paymentAction, $stateObject)
    {
        $stateObject->setState(\Magento\Sales\Model\Order::STATE_PENDING_PAYMENT);
        $stateObject->setStatus(\Magento\Sales\Model\Order::STATE_PENDING_PAYMENT);
        $stateObject->setIsNotified(false);

        $this->commandPool->get('create_payment_link')
            ->execute([
                'payment' => $this->paymentDataObjectFactory->create($this->getInfoInstance())
            ]);
        
        return $this;
    }
}

