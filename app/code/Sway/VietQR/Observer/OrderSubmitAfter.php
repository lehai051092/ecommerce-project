<?php

namespace Sway\VietQR\Observer;

use Exception;
use Magento\Framework\App\ResourceConnection;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Magento\Catalog\Model\ResourceModel\Product\CollectionFactory as ProductCollectionFactory;
use Psr\Log\LoggerInterface;
use Sway\VietQR\Model\Rest\VietQRApi;

class OrderSubmitAfter implements ObserverInterface
{
    const TABLE_CATALOG_ENTITY = "catalog_product_entity";

    /**
     * @var ProductCollectionFactory
     */
    public ProductCollectionFactory $productCollectionFactory;
    /**
     * @var ResourceConnection
     */
    public ResourceConnection $resourceConnection;
    /**
     * @var LoggerInterface ;;
     */
    public LoggerInterface $logger;
    /**
     * @var VietQRApi
     */
    public VietQRApi $vietQRApi;

    /**
     * @param VietQRApi $vietQRApi
     * @param ProductCollectionFactory $productCollectionFactory
     * @param ResourceConnection $resourceConnection
     * @param LoggerInterface $logger
     */
    public function __construct(
        VietQRApi                $vietQRApi,
        ProductCollectionFactory $productCollectionFactory,
        ResourceConnection       $resourceConnection,
        LoggerInterface          $logger)
    {
        $this->vietQRApi = $vietQRApi;
        $this->productCollectionFactory = $productCollectionFactory;
        $this->resourceConnection = $resourceConnection;
        $this->logger = $logger;
    }

    /**
     * @param Observer $observer
     * @return void
     * @throws Exception
     */
    public function execute(Observer $observer)
    {
        $productIds = [];
        //event split quote
        $orders = $observer->getEvent()->getOrders();
        // event  core
        $order = $observer->getEvent()->getOrder();

        if ($order) {
            $imageQrUrl = $this->renderQrCode($order);
            $order->setData("order_entity_origin", $order->getId());
            $order->setData('qr_code', $imageQrUrl);
            foreach ($order->getAllVisibleItems() as $item) {
                $productIds[$item->getProduct()->getId()] = $item->getQtyOrdered();
            }
            $order->save();
        } else if ($orders) {
            $lastOrderId = $observer->getEvent()->getLastOrderId();
            foreach ($orders as $order) {
                foreach ($order->getAllVisibleItems() as $item) {
                    $productIds[$item->getProduct()->getId()] = $item->getQtyOrdered();
                }
                $imageQrUrl = $this->renderQrCode($order);
                $order->setData('qr_code', $imageQrUrl);
                $order->setData("order_entity_origin", $lastOrderId);
                $order->save();
            }
        }
        if (!empty($productIds)) {
            $this->saveNumberSell($productIds);
        }
    }

    /**
     * @param $productIds
     * @return void
     */
    public function saveNumberSell($productIds)
    {
        try {
            $productUpdate = [];
            $connection = $this->resourceConnection->getConnection();
            $table_entity = $connection->getTableName(self::TABLE_CATALOG_ENTITY);
            $productsCollection = $this->productCollectionFactory->create();
            $productsCollection->addAttributeToSelect('*')
                ->addAttributeToFilter('entity_id', ['in' => array_keys($productIds)]);

            foreach ($productsCollection as $product) {
                $productUpdate[$product->getId()] = [
                    'entity_id' => $product->getId(),
                    'sku' => $product->getSku(),
                    'number_sell' => $product->getNumberSell() + (int)$productIds[$product->getId()]
                ];
            }
            if (!empty($productUpdate)) {
                $this->resourceConnection->getConnection()->insertOnDuplicate($table_entity, $productUpdate);
            }
        } catch (\Exception $e) {
            $this->logger->critical($e);
        }
    }

    /**
     * @throws Exception
     */
    public function renderQrCode($order)
    {
        if ($order->getPayment()->getMethod() == "vietqr") {
            if ($order->getData('use_prepayment_deposit')) {
                $amount = $order->getData('total_deposit_amount');
            } else {
                $amount = $order->getGrandTotal();
            }
            $addInfo = "SW ".$order->getId()." END";
            $requestBody['amount'] = $amount;
            $requestBody['addInfo'] = $addInfo;
            return $this->vietQRApi->handleGenerateQRCode($requestBody);
        }
        return null;

    }

}
