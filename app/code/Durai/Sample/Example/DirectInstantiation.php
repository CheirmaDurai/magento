<?php
namespace Durai\Sample\Example;

use Magento\Framework\App\ObjectManager;

class DirectInstantiation
{
    /**
     * Bad example to create a new instance via Object Manager since it breaks the Dependency Injection pattern.
     * Never use Object Manager directly in production code.
     * This is just for demonstration purposes.
     **/

    protected $objectManager;

    public function __construct(ObjectManager $objectManager)
    {
        $this->objectManager = $objectManager;
    }

    public function getSharedInstance()
    {
        return new Shared();
    }

    public function getSharedInstanceThroughOM()
    {
        return $this->objectManager->create(Shared::class);
    }

    public function getSharedInstanceThroughOMInstanceMethod()
    {
        return ObjectManager::getInstance()->create(Shared::class);
    }
}
