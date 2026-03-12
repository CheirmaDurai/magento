<?php
/**
 * Checkout.com webhook controller to handle incoming webhook requests from Checkout.com
 */
namespace Qb\Checkoutcom\Controller\Webhook;

use Magento\Framework\App\RequestInterface;
use Magento\Framework\Controller\ResultFactory;
use Magento\Framework\App\Action\HttpGetActionInterface;
use Magento\Framework\App\CsrfAwareActionInterface;
use Magento\Framework\App\Request\InvalidRequestException;
use Psr\Log\LoggerInterface;

class Index implements HttpGetActionInterface, CsrfAwareActionInterface
{
    protected $request;
    protected $resultFactory;
    protected $logger;

    public function __construct(
        LoggerInterface $logger,
        RequestInterface $request,
        ResultFactory $resultFactory
    ) {
        $this->request = $request;
        $this->resultFactory = $resultFactory;
        $this->logger = $logger;
    }

    public function execute()
    {
        $payload = $this->request->getContent();

        $this->logger->info('Webhook data received:', ['data' => $payload]);

        return $this->resultFactory
            ->create(ResultFactory::TYPE_RAW)
            ->setContents('OK');
    }

    /**
     * Disable CSRF validation for webhook
     */
    public function createCsrfValidationException(
        RequestInterface $request
    ): ?InvalidRequestException {
        return null;
    }

    public function validateForCsrf(
        RequestInterface $request
    ): bool {
        return true;
    }
}
