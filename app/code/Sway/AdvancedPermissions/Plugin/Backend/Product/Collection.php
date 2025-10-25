<?php
declare(strict_types=1);

namespace Sway\AdvancedPermissions\Plugin\Backend\Product;

use Sway\AdvancedPermissions\Helper\Data;

/**
 * Class Sway\AdvancedPermissions\Plugin\Backend\Product\Collection
 */
class Collection
{
    /**
     * @var Data
     */
    private $helper;

    /**
     * @param Data $helper
     */
    public function __construct(
        Data $helper
    ) {
        $this->helper = $helper;
    }

    /**
     * @param \Magento\Catalog\Model\ResourceModel\Product\Collection $collection
     * @param $printQuery
     * @param $logQuery
     * @return array|false[]
     */
    public function beforeLoad(
        \Magento\Catalog\Model\ResourceModel\Product\Collection $collection,
        $printQuery = false,
        $logQuery = false
    ) {
        $currentAdminId = $this->helper->getCurrentUserId();
        $isAllowAll = $this->helper->isAllowed( Data::RESOURCE_ACCESS_ALL_PRODUCT);
        if ($currentAdminId && !$isAllowAll) {
            $collection->addFieldToFilter(Data::AGENCY_ID_FIELD_NAME, $currentAdminId);
        }

        return [$printQuery, $logQuery];
    }
}
