<?php
namespace Qb\DuraiBlog\Controller\Adminhtml\Blog;

use Magento\Backend\App\Action;
use Magento\Framework\App\Action\HttpPostActionInterface;
use Magento\Backend\App\Action\Context;
use Qb\DuraiBlog\Model\BlogFactory;

class Save extends Action implements HttpPostActionInterface
{
    const ADMIN_RESOURCE = 'Qb_DuraiBlog::edit';

    protected $blogFactory;

    /**
     * Index constructor.
     *
     * @param Context $context
     * @param BlogFactory $blogFactory
     */
    public function __construct(
        Context $context,
        BlogFactory $blogFactory
    ) {
        parent::__construct($context);
        $this->blogFactory = $blogFactory;
    }

    public function execute()
    {
        $data = $this->getRequest()->getPostValue();
        if ($data) {
            try {
                $model = $this->blogFactory->create();
                $model->setData($data);
                $message = $model->getId() ? __('Blog data updated successfully.') : __('Blog data saved successfully.');
                $model->save();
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
