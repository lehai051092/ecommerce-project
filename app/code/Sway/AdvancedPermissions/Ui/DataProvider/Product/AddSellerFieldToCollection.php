<?php
declare(strict_types=1);

namespace Sway\AdvancedPermissions\Ui\DataProvider\Product;

use Magento\Framework\Data\Collection;
use Magento\Framework\Exception\LocalizedException;
use Magento\Ui\DataProvider\AddFieldToCollectionInterface;

class AddSellerFieldToCollection implements AddFieldToCollectionInterface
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
            'seller_id',
            'marketplace_product',
            'seller_id',
            'mageproduct_id=entity_id',
            null,
            'left'
        );
        $collection->joinTable(
            'customer_entity',
            'entity_id = seller_id',
            [
                'seller_firstname' => 'firstname',
                'seller_lastname' => 'lastname',
            ],
            null,
            'left'
        );
    }

}
