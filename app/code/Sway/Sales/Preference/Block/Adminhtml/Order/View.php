<?php
declare(strict_types=1);

namespace Sway\Sales\Preference\Block\Adminhtml\Order;

class View extends \Magento\Sales\Block\Adminhtml\Order\View
{
    protected function _construct()
    {
        parent::_construct();
        $order = $this->getOrder();

        $this->removeButton('order_ship');
        $this->removeButton('order_unhold');
        $this->removeButton('order_hold');
        $this->removeButton('order_edit');
        if ($this->_isAllowedAction(
                'Magento_Sales::ship'
            ) && $order->canShip() && !$order->getForcedShipmentWithInvoice()
            && $order->getStatus() == "delivering"
        ) {
            $this->addButton(
                'order_ship_new ',
                [
                    'label' => __('Xác nhận đã giao hàng'),
                    'onclick' => 'setLocation(\'' . $this->getShipUrl() . '\')',
                    'class' => 'ship'
                ]
            );
        }

        if ($this->_isAllowedAction(
                'Magento_Sales::ship'
            ) && $order->canShip() && !$order->getForcedShipmentWithInvoice()
            && $order->getStatus() == "waiting_delivery"
        ) {
            $this->addButton(
                'order_update_status',
                [
                    'label' => __('Gọi vận chuyển'),
                    'onclick' => 'setLocation(\'' . $this->updateStatusCallShip($order->getId()) . '\')',
                    'class' => 'ship'
                ]
            );
        }

        return $this;
    }

    public function updateStatusCallShip($orderId) {
        $params = ['order_id' => $orderId, 'form_key' => $this->formKey->getFormKey()];
        return $this->getUrl('sway_sales/order/delivering');
    }
}
