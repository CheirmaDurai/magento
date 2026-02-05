<?php
namespace Durai\Sample\Plugin;

use Magento\Catalog\Api\ProductRepositoryInterface;
use Magento\TestFramework\ErrorLog\Logger;
use Psr\Log\LoggerInterface;

class ProductRepoSamplePlugin
{
    protected $logger;

    public function __construct(LoggerInterface $logger)
    {
        $this->logger = $logger;
    }

    public function beforeGetById(
        ProductRepositoryInterface $subject,
        ...$args
    ) {
        $this->logger->info('Before GetById plugin called with args: ' . implode(', ', $args));
        $this->logger->info('Before GetById plugin called with args: ' . print_r($args, true));
        /*$args[0] = 2;
        $this->logger->info('Before GetById plugin called with modified args: ' . print_r($args, true));
        */
        return $args;
    }

    public function aroundGetById(
        ProductRepositoryInterface $subject,
        callable $proceed,
        ...$args
    ) {
        $this->logger->info('Around GetById plugin called with args: ' . implode(', ', $args));
        $result = $proceed(...$args);
        $this->logger->info('Around GetById plugin after proceed with product id: ' . $result->getId());
        return $result;
    }

    public function afterGetById(
        ProductRepositoryInterface $subject,
        $result,
        ...$args
    ) {
        $this->logger->info('After GetById plugin called with args: ' . implode(', ', $args));
        $this->logger->info('After GetById plugin with product id: ' . $result->getId());
        return $result;
    }
}
