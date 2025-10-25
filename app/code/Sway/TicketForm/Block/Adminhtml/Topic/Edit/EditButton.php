<?php


namespace Sway\TicketForm\Block\Adminhtml\Topic\Edit;

use Magento\Framework\View\Element\UiComponent\Control\ButtonProviderInterface;
use Sway\TicketForm\Block\Adminhtml\TicketForm\Edit\GenericButton;

class EditButton extends GenericButton implements ButtonProviderInterface
{
    /**
     * @return array
     */
    public function getButtonData()
    {
        return [
            'label' => __('Save Topic'),
            'class' => 'save primary',
            'data_attribute' => [
                'mage-init' => ['button' => ['event' => 'save']],
                'form-role' => 'save',
            ],
            'sort_order' => 90,
        ];
    }
}
