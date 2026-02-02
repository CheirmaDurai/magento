<?php
namespace Qb\DuraiBlog\Controller\Adminhtml\Blog;

use Magento\Backend\App\Action;
use Magento\Framework\App\Action\HttpPostActionInterface;
use Magento\Backend\App\Action\Context;
use Magento\Framework\Event\ManagerInterface as MagentoEventManager;
use Psr\Log\LoggerInterface;
use Qb\DuraiBlog\Model\BlogFactory;

class Save extends Action implements HttpPostActionInterface
{
    const ADMIN_RESOURCE = 'Qb_DuraiBlog::edit';

    protected $blogFactory;
    protected $eventManager;
    protected $logger;

    /**
     * Index constructor.
     *
     * @param Context $context
     * @param BlogFactory $blogFactory
     */
    public function __construct(
        Context $context,
        BlogFactory $blogFactory,
        MagentoEventManager $eventManager,
        LoggerInterface $logger
    ) {
        parent::__construct($context);
        $this->blogFactory = $blogFactory;
        $this->eventManager = $eventManager;
        $this->logger = $logger;
    }

    public function execute()
    {
        $data = $this->getRequest()->getPostValue();
        if ($data) {
            try {
                $model = $this->blogFactory->create();
                $model->setData($data);
                if ($model->getId()) {
                    $message = __('Blog data updated successfully.');
                    $model->setData('updated_at', date('Y-m-d H:i:s'));
                    $type = 'update';
                } else {
                    $message = __('Blog data saved successfully.');
                    $type = 'create';
                }
                $model->save();
                $this->eventManager->dispatch(
                    'Qb_durai_blog_post_save_after',
                    ['post_model' => $model, 'type' => $type]
                );
                $this->logger->info($message);
                $this->messageManager->addSuccessMessage($message);
            } catch (\Exception $e) {
                $this->messageManager->addErrorMessage(__('Error saving data: %1', $e->getMessage()));
            }
        }

        $backParam = $this->getRequest()->getParam('back');
        if ($backParam && strtolower($backParam) == 'edit') {
            return $this->_redirect('*/*/edit', ['id' => $model->getId()]); // Redirect to the blog edit page
        } else {
            return $this->_redirect('*/*/index'); // Redirect back to the blog listing page
        }
    }
}
