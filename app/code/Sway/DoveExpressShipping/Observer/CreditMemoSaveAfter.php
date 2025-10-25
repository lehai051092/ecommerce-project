<?php
declare(strict_types=1);

namespace Sway\DoveExpressShipping\Observer;

use Exception;
use Magento\Framework\DataObject;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Magento\Sales\Model\Order;
use Sway\DoveExpressShipping\Model\ResourceModel\History\CollectionFactory as CollectionHistoryFactory;
use Sway\DoveExpressShipping\Model\Rest\Common\BillCancel;

class CreditMemoSaveAfter implements ObserverInterface
{
    /**
     * @var BillCancel
     */
    private BillCancel $billCancel;

    /**
     * @var CollectionHistoryFactory
     */
    private CollectionHistoryFactory $collectionHistoryFactory;

    /**
     * OrderCancelAfter constructor.
     * @param BillCancel $billCancel
     * @param CollectionHistoryFactory $collectionHistoryFactory
     */
    public function __construct(
        BillCancel $billCancel,
        CollectionHistoryFactory $collectionHistoryFactory
    ) {
        $this->billCancel = $billCancel;
        $this->collectionHistoryFactory = $collectionHistoryFactory;
    }

    /**
     * @param Observer $observer
     * @throws Exception
     */
    public function execute(Observer $observer)
    {
        $creditmemo = $observer->getCreditmemo();
        /**
         * @var Order $order
         */
        $order = $creditmemo->getOrder();
        $history = $this->getHistoryByOrderId($order->getEntityId());

        if ($history) {
            $billData = $this->billCancel->execute($history->getData('c_bill'));
            if ($billData && $billData->status === 200) {
                $history->setData('is_refunded_ship', true)->save();
            }
        }

        $order->setData('is_refunded_ship', true)->save();
    }

    /**
     * @param $orderId
     * @return DataObject
     */
    private function getHistoryByOrderId($orderId)
    {
        return $this->collectionHistoryFactory->create()
            ->addFieldToSelect('*')
            ->addFieldToFilter('order_id', $orderId)
            ->getFirstItem();
    }
}
