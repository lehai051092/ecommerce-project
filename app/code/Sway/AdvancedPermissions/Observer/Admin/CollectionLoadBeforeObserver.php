<?php
declare(strict_types=1);

namespace Sway\AdvancedPermissions\Observer\Admin;

use Magento\Customer\Model\ResourceModel\Customer;
use Magento\Catalog\Model\ResourceModel\Product;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Magento\Sales\Model\ResourceModel\Order\Grid\Collection as OrderGridCollection;
use Magento\Sales\Model\ResourceModel\Order\Collection as OrderCollection;
use Magento\Sales\Model\ResourceModel\Order\Invoice;
use Magento\Sales\Model\ResourceModel\Order\Creditmemo;
use Magento\Sales\Model\ResourceModel\Order\Payment\Transaction;
use Magento\Sales\Model\ResourceModel\Order\Shipment;
use Sway\AdvancedPermissions\Helper\Data;
use Sway\AdvancedPermissions\Helper\Data\Proxy;
use Sway\DoveExpressShipping\Model\ResourceModel\History;
use Sway\DoveExpressShipping\Model\ResourceModel\History\Collection;
use Webkul\Marketplace\Model\ResourceModel\Seller;
use Zend_Db_Select_Exception;

/**
 * Class Sway\AdvancedPermissions\Observer\Admin\CollectionLoadBeforeObserver
 */
class CollectionLoadBeforeObserver implements ObserverInterface
{
    /**
     * @var \Sway\AdvancedPermissions\Helper\Data
     */
    private $helper;

    /**
     * @param Proxy $helper
     */
    public function __construct(
        \Sway\AdvancedPermissions\Helper\Data\Proxy $helper
    ) {
        $this->helper = $helper;
    }

    /**
     * @param  Observer $observer
     * @return void
     * @throws Zend_Db_Select_Exception
     */
    public function execute(Observer $observer)
    {
        /** @var \Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection $collection */
        $collection = $observer->getCollection();
        $resource = $collection->getResource();
        if (!$this->canAddFilter($collection)) {
            return;
        }
        $currentAgencyId = $this->helper->getCurrentUserId();
        if (!$currentAgencyId) {
            return;
        }
        $isOrderCollection = $collection instanceof OrderCollection || $collection instanceof OrderGridCollection;
        if ($isOrderCollection && !$this->helper->isAllowed(Data::RESOURCE_ACCESS_ALL_ORDER)) {
            $collection->addFieldToFilter(Data::AGENCY_ID_FIELD_NAME, $this->helper->getCurrentUserId());
        }

        $isLimitInvoice = $collection->getResource() instanceof Invoice &&
            !$this->helper->isAllowed(Data::RESOURCE_ACCESS_ALL_INVOICE);
        $isLimitCreditMemo = $collection->getResource() instanceof Creditmemo &&
            !$this->helper->isAllowed(Data::RESOURCE_ACCESS_ALL_CREDITMEMO);
        $isLimitShipment = $collection->getResource() instanceof Shipment &&
            !$this->helper->isAllowed(Data::RESOURCE_ACCESS_ALL_SHIPMENT);
        $isLimitTransaction = $collection->getResource() instanceof Transaction &&
            !$this->helper->isAllowed(Data::RESOURCE_ACCESS_ALL_TRANSACTION);

        if ($isLimitInvoice || $isLimitCreditMemo || $isLimitShipment) {
            $select = $collection->getSelect();

            //  Check if table has been joined
            $alias = $this->getAliasJoinedTable($select, $collection->getTable('sales_order'));

            if (!$alias) {
                $alias = 'so';
                $collection->getSelect()->joinLeft(
                    [$alias => $collection->getTable('sales_order')],
                    sprintf('main_table.order_id = %s.entity_id', $alias),
                    null
                );
            }
            $collection->getSelect()->where(
                sprintf('%s.%s = ?', $alias, Data::AGENCY_ID_FIELD_NAME),
                $currentAgencyId
            );
        }
        if ($isLimitTransaction) {
            $collection->getSelect()->where(
                sprintf('%s.%s = ?', 'so', Data::AGENCY_ID_FIELD_NAME),
                $currentAgencyId
            );
        }

        $isLimitCustomer = $resource instanceof Customer &&
            !$this->helper->isAllowed(Data::RESOURCE_ACCESS_ALL_CUSTOMER);
        if ($isLimitCustomer) {
            $collection->getSelect()->joinLeft(
                ['ce' => $collection->getTable('customer_entity')],
                'main_table.entity_id = ce.entity_id'
            )->where(
                sprintf('%s.%s = ?', 'ce', Data::AGENCY_ID_FIELD_NAME),
                $currentAgencyId
            );
        }

        $isLimitSellerProduct = $resource instanceof \Webkul\Marketplace\Model\ResourceModel\Product &&
            !$this->helper->isAllowed(Data::RESOURCE_ACCESS_ALL_SELLER_PRODUCT);
        if ($isLimitSellerProduct) {
            $collection->getSelect()->joinLeft(
                ['cpe' => $collection->getTable('catalog_product_entity')],
                'main_table.mageproduct_id = cpe.entity_id'
            )->where(
                sprintf('%s.%s = ?', 'cpe', Data::AGENCY_ID_FIELD_NAME),
                $currentAgencyId
            );
        }

        $isLimitSeller = $resource instanceof Seller &&
            !$this->helper->isAllowed(Data::RESOURCE_ACCESS_ALL_SELLER) &&
            $collection instanceof Seller\Grid\Collection;
        if ($isLimitSeller) {
            $collection->getSelect()->joinLeft(
                ['ce' => $collection->getTable('customer_entity')],
                'main_table.seller_id = ce.entity_id'
            )->where(
                sprintf('%s.%s = ?', 'ce', Data::AGENCY_ID_FIELD_NAME),
                $currentAgencyId
            );
        }
        $isLimitDoveExpressShippingHistory = $resource instanceof Collection && !$this->helper->isAllowed(Data::RESOURCE_ACCESS_ALL_SHIPPING_HISTORY);
        if ($isLimitDoveExpressShippingHistory) {
            $alias = 'so';
            $collection->getSelect()->joinLeft(
                [$alias => $collection->getTable('sales_order')],
                sprintf('main_table.order_id = %s.entity_id', $alias),
                null
            )->where(
                sprintf('%s.%s = ?', $alias, Data::AGENCY_ID_FIELD_NAME),
                $currentAgencyId
            );
        }
    }

    private function canAddFilter($collection)
    {
        /** @var \Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection $collection */
        $resource = $collection->getResource();
        if (
            $collection instanceof OrderCollection ||
            $collection instanceof OrderGridCollection ||
            $resource instanceof Invoice ||
            $resource instanceof Creditmemo ||
            $resource instanceof Shipment ||
            $resource  instanceof Transaction ||
            $resource instanceof \Webkul\Marketplace\Model\ResourceModel\Product ||
            $resource instanceof Seller ||
            $resource instanceof Customer ||
            $resource instanceof Collection
        ) {
            return true;
        }
        return false;
    }

    /**
     * @param  \Magento\Framework\DB\Select $select
     * @param  string $tableName
     * @return false|int|string
     * @throws Zend_Db_Select_Exception
     */
    private function getAliasJoinedTable($select, $tableName)
    {
        $from = $select->getPart(\Zend_Db_Select::FROM);
        foreach ($from as $alias => $data) {
            if ($data['tableName'] == $tableName) {
                return $alias;
            }
        }

        return false;
    }
}
