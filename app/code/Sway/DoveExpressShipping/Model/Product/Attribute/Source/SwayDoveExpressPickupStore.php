<?php
/**
 * Copyright ©  All rights reserved.
 * See COPYING.txt for license details.
 */
declare(strict_types=1);

namespace Sway\DoveExpressShipping\Model\Product\Attribute\Source;

use Magento\Eav\Model\Entity\Attribute\Source\AbstractSource;
use Magento\Framework\DB\Ddl\Table;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Store\Model\StoreManagerInterface;
use Sway\DoveExpressShipping\Model\ResourceModel\PickupLocation\CollectionFactory;

class SwayDoveExpressPickupStore extends AbstractSource
{
    /**
     * @var CollectionFactory
     */
    protected $collectionFactory;

    /**
     * SwayDoveExpressPickupStore constructor.
     * @param StoreManagerInterface $storeManager
     * @param CollectionFactory $collectionFactory
     */
    public function __construct(
        CollectionFactory $collectionFactory
    ) {
        $this->collectionFactory = $collectionFactory;
    }

    /**
     * getAllOptions
     *
     * @return array
     * @throws NoSuchEntityException
     */
    public function getAllOptions()
    {
        $this->_options = [
            [
                'label' => __('None'),
                'value' => '',
            ],
        ];

        $parentLocations = $this->collectionFactory->create()
            ->addFieldToSelect('*')
            ->addFieldToFilter('type', 'province')
            ->load();
//        echo "<pre>";
//        var_dump($parentLocation->getData());die;
        foreach ($parentLocations as $parentLocation) {
//            $this->_options = array_merge($this->_options, [
//                [
//                    'label' => $parentLocation->getData('name'),
//                    'value' => $parentLocation->getData('pickup_location_id'),
//                ]
//            ]);

            $locations = $this->collectionFactory->create()
                ->addFieldToSelect('*')
                ->addFieldToFilter('parent_id', $parentLocation->getData('pickup_location_id'));

            if ($locations->count() > 0) {
                foreach ($locations as $location) {
                    $this->_options[] = [
                        'label' => $parentLocation->getData('name') ." - ".$location->getData('name'),
                        'value' => $location->getData('pickup_location_id'),
                    ];
                }
            }
        }
        return $this->_options;
    }

    /**
     * @return array
     */
    public function getFlatColumns()
    {
        $attributeCode = $this->getAttribute()->getAttributeCode();
        return [
            $attributeCode => [
                'unsigned' => false,
                'default' => null,
                'extra' => null,
                'type' => Table::TYPE_TEXT,
                'length' => 255,
                'nullable' => true,
                'comment' => $attributeCode . ' column',
            ],
        ];
    }

    /**
     * @return array
     */
    public function getFlatIndexes()
    {
        $indexes = [];

        $index = 'IDX_' . strtoupper($this->getAttribute()->getAttributeCode());
        $indexes[$index] = ['type' => 'index', 'fields' => [$this->getAttribute()->getAttributeCode()]];

        return $indexes;
    }

    /**
     * @param int $store
     * @return \Magento\Framework\DB\Select|null
     */
    public function getFlatUpdateSelect($store)
    {
        return $this->eavAttrEntity->create()->getFlatUpdateSelect($this->getAttribute(), $store);
    }
}
