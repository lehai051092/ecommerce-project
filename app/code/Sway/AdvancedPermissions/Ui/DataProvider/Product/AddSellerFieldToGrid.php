<?php
declare(strict_types=1);

namespace Sway\AdvancedPermissions\Ui\DataProvider\Product;

use Magento\Framework\Data\Collection;
use Magento\Ui\DataProvider\AddFilterToCollectionInterface;

/**
 * Class Sway\AdvancedPermissions\Ui\DataProvider\Product\AddAgencyFieldToGrid
 */
class AddSellerFieldToGrid implements AddFilterToCollectionInterface
{
    /**
     * @param \Magento\Catalog\Ui\DataProvider\Product\ProductCollection $collection
     * @param $field
     * @param $condition
     * @return void
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function addFilter(Collection $collection, $field, $condition = null)
    {
        if (isset($condition['like'])) {
            $collection->addFieldToFilter(
                [
                    ['attribute' => 'seller_firstname', $condition],
                    ['attribute' => 'seller_lastname', $condition],
                ]
            );
        }
    }
}
