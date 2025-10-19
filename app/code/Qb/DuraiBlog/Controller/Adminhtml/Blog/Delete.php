<?php
namespace Qb\DuraiBlog\Controller\Adminhtml\Blog;

use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\App\Action\HttpGetActionInterface;
use Qb\DuraiBlog\Model\BlogFactory;

class Delete extends Action implements HttpGetActionInterface
{
    protected $_publicActions = ['delete']; # @todo: To be removed. Temporarily added to skip CSRF token check
    const ADMIN_RESOURCE = 'Qb_DuraiBlog::delete';
    protected $blogFactory;

    public function __construct(
        Context $context,
        BlogFactory $blogFactory
    ) {
        parent::__construct($context);
        $this->blogFactory = $blogFactory;
    }

    public function execute()
    {
        $id = $this->getRequest()->getParam('id');
        if ($id) {
            try {
                $post = $this->blogFactory->create()->load($id);
                $post->delete();
                $this->messageManager->addSuccessMessage(__('The blog has been deleted.'));
            } catch (\Exception $e) {
                $this->messageManager->addErrorMessage($e->getMessage());
            }
        }
        return $this->_redirect('*/*/');
    }
}
