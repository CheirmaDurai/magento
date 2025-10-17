<?php
namespace Qb\DuraiBlog\Controller\Adminhtml\Blog;

use Magento\Backend\App\Action;
use Magento\Framework\App\Action\HttpGetActionInterface;
use Magento\Backend\App\Action\Context;
use Magento\Framework\View\Result\PageFactory;
use Qb\DuraiBlog\Model\BlogFactory;

class Edit extends Action implements HttpGetActionInterface
{
    const MENU_ID = "Qb_DuraiBlog::blog_list";
    protected $_publicActions = ['edit']; # To allow access without ACL check

    /**
     * @var PageFactory
     */
    protected $resultPageFactory;

    protected $blogFactory;

    /**
     * Index constructor.
     *
     * @param Context $context
     * @param PageFactory $resultPageFactory
     */
    public function __construct(
        Context $context,
        PageFactory $resultPageFactory,
        BlogFactory $blogFactory
    ) {
        parent::__construct($context);
        $this->resultPageFactory = $resultPageFactory;
        $this->blogFactory = $blogFactory;
    }

    public function execute()
    {
        $id = $this->getRequest()->getParam('id');
        $model = $this->blogFactory->create();

        if ($id) {
            $model->load($id);
            if (!$model->getId()) {
                $this->messageManager->addErrorMessage(__('This blog no longer exists.'));
                return $this->_redirect('*/*/index');
            }
        }

        $resultPage = $this->resultPageFactory->create();
        $resultPage->setActiveMenu(static::MENU_ID);
        $resultPage->getConfig()->getTitle()->prepend(
            $id ? __('Edit Blog') : __('New Blog')
        );

        return $resultPage;
    }
}
