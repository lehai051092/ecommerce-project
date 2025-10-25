<?php
declare(strict_types=1);

namespace Sway\AdvancedPermissions\Ui\DataProvider\Product;

use Magento\Framework\Data\Collection;
use Magento\Framework\Exception\LocalizedException;
use Magento\Ui\DataProvider\AddFieldToCollectionInterface;

class AddAgencyFieldToCollection implements AddFieldToCollectionInterface
{
    /**
     * @param \Magento\Catalog\Ui\DataProvider\Product\ProductCollection $collection
     * @param $field
     * @param $alias
     * @return void
     * @throws LocalizedException
     */
    public function addField(Collection $collection, $field, $alias = null)
    {
        $collection->joinField(
            'agency_firstname',
            'admin_user',
            'firstname',
            'user_id=agency_id',
            null,
            'left'
        )->joinField(
            'agency_lastname',
            'admin_user',
            'lastname',
            'user_id=agency_id',
            null,
            'left'
        );
    }
}
