<?php
declare(strict_types=1);

namespace Sway\VNPAY\Cron;

use Magento\Sales\Api\OrderManagementInterface;
use Magento\Sales\Model\ResourceModel\Order\CollectionFactory as OrderCollectionFactory;
use Sway\VNPAY\Helper\Config;
use Webkul\Marketplace\Model\OrdersFactory as MpOrdersModel;

class DisablePendingPayment
{
    /**
     * @var \Psr\Log\LoggerInterface
     */
    protected $logger;
    /**
     * @var OrderCollectionFactory
     */
    protected OrderCollectionFactory $orderCollectionFactory;
    /**
     * @var Config
     */
    protected Config $helperConfig;

    /**
     * @var MpOrdersModel
     */
    protected MpOrdersModel $mpOrdersModel;
    /**
     * @var OrderManagementInterface
     */
    protected  $orderManagementInterface;

    /**
     * Constructor
     *
     * @param \Psr\Log\LoggerInterface $logger
     * @param OrderCollectionFactory $orderCollectionFactory
     * @param MpOrdersModel $mpOrdersModel
     * @param OrderManagementInterface $orderManagementInterface
     * @param Config $helperConfig
     */
    public function __construct(
        \Psr\Log\LoggerInterface $logger,
        OrderCollectionFactory   $orderCollectionFactory,
        MpOrdersModel $mpOrdersModel,
        OrderManagementInterface $orderManagementInterface,
        Config                   $helperConfig
    ) {
        $this->logger = $logger;
        $this->orderCollectionFactory = $orderCollectionFactory;
        $this->mpOrdersModel = $mpOrdersModel;
        $this->orderManagementInterface = $orderManagementInterface;
        $this->helperConfig = $helperConfig;
    }

    /**
     * Execute the cron
     *
     * @return void
     */
    public function execute()
    {
        try {
            $collection = $this->orderCollectionFactory->create();
            $timestampCompare = strtotime("now") - (60 * $this->helperConfig->getCancelOrderAfter());
            $timeCompare = date('Y-m-d H:i:s', $timestampCompare);
            $collection->addFieldToSelect('*')
                ->addFieldToFilter("status", ["in" => ["pending", "pending_payment"]])
                ->addFieldToFilter("created_at", array('lt' => $timeCompare));
            $collection->getSelect()
                ->join(["sop" => "sales_order_payment"],
                    'main_table.entity_id = sop.parent_id',
                    array('method')
                )
                ->where('sop.method = ?', "vnpay");
            $orderCollection = $collection->load();
            if (count($orderCollection)) {
                foreach ($orderCollection as $order) {
                    if ($order->canCancel()) {
                        $this->orderManagementInterface->cancel($order->getEntityId());
                        $mkOrderCollection = $this->getOrderSellerData($order->getEntityId());
                        $mkOrderCollection->setTrackingNumber('canceled');
                        $mkOrderCollection->setCarrierName('canceled');
                        $mkOrderCollection->setIsCanceled(1);
                        $mkOrderCollection->setOrderStatus('canceled');
                        $mkOrderCollection->save();
                        $this->logger->info(sprintf("Hủy thành công đơn hàng %s", $order->getIncrementId()));
                    }
                }
            }
        } catch (\Exception $exception) {
            $this->logger->critical($exception->getMessage());
        }
    }


    public function getOrderSellerData($orderId)
    {
        return $this->mpOrdersModel->create()
            ->getCollection()
            ->addFieldToFilter('order_id', $orderId)->getFirstItem();
    }
}
