<?php
namespace Qb\DuraiBlog\Block\Adminhtml\Button;

use Magento\Framework\View\Element\UiComponent\Control\ButtonProviderInterface;

class SaveAndContinue extends Generic implements ButtonProviderInterface
{
    /**
     * @return array
     */
    public function getButtonData()
    {
        $id = $this->context->getRequest()->getParam('id');
        if ($id) {
            return [];
        }

        $data = [
            'label' => __('Save and Continue Edit'),
            'class' => 'save',
            'data_attribute' => [
                'mage-init' => [
                    'button' => [
                        'event' => 'saveAndContinueEdit'
                    ]
                ],
            ],
            'sort_order' => 20,
        ];

        return $data;
    }
}
