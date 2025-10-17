<?php
namespace Qb\DuraiBlog\Block\Adminhtml\Add;

use Magento\Framework\View\Element\UiComponent\Control\ButtonProviderInterface;

class SaveButton extends GenericButton implements ButtonProviderInterface
{
    /**
     * @return array
     */
    public function getButtonData()
    {
        $id = $this->context->getRequest()->getParam('id');

        $data = [
            'label' => $id ? __('Update Blog') : __('Save Blog'),
            'class' => 'save primary',
            'data_attribute' => [
                'mage-init' => [
                    'button' => [
                        'event' => 'save'
                    ]
                ],
                'form-role' => 'save',
            ],
            'sort_order' => 30,
        ];

        return $data;
    }
}
