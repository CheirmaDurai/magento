<?php
namespace Qb\DuraiBlog\Block\Adminhtml\Add;

use Magento\Backend\Block\Widget\Context;
use Magento\Framework\View\Element\UiComponent\Control\ButtonProviderInterface;

class DeleteButton extends GenericButton implements ButtonProviderInterface
{
    protected $context;

    public function __construct(
        Context $context
    ) {
        $this->context = $context;
    }

    public function getButtonData()
    {
        $id = $this->context->getRequest()->getParam('id');
        if (!$id) {
            return [];
        }

        $data = [
            'label' => __('Delete'),
            'class' => 'delete',
            'on_click' => "deleteConfirm('" . __('Are you sure you want to delete this?') . "', '" . $this->getDeleteUrl() . "')",
            'sort_order' => 20,
        ];

        return $data;
    }

    public function getDeleteUrl()
    {
        $id = $this->context->getRequest()->getParam('id');
        return $this->getUrl('*/*/delete', ['id' => $id]);
    }
}
