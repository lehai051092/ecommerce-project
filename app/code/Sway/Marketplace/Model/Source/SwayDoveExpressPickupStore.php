<?php
declare(strict_types=1);

namespace Sway\Marketplace\Model\Source;

use Magento\Eav\Model\Entity\Attribute\Source\AbstractSource;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Store\Model\StoreManagerInterface;
use Sway\DoveExpressShipping\Model\ResourceModel\PickupLocation\CollectionFactory;
use Sway\VietnamLocation\Api\Data\VietnamLocationInterface;

class SwayDoveExpressPickupStore extends AbstractSource
{
    /**
     * @var CollectionFactory
     */
    protected $collectionFactory;

    /**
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

        foreach ($parentLocations as $parentLocation) {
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
     * @return false|string
     */
    public function getPickupDataJson() {
        $data = [
            'region' => $this->getPickupDataByType('regions'),
            'province' => $this->getPickupDataByType('province'),
            'district' => $this->getPickupDataByType('district')
        ];
        return json_encode($data);
    }

    public function getPickupDataByType($type)
    {
        $locations = $this->collectionFactory->create()
            ->addFieldToSelect('*')
            ->addFieldToFilter('type', $type);
        $result = [
            [
                'label' => 'None',
                'value' => ''
            ]
        ];
        foreach ($locations as $location) {
            $result[] = [
                'label' => $location->getName(),
                'value' => $location->getPickupLocationId(),
                'id' => $location->getPickupLocationId(),
                'parent_id' => $location->getParentId(),
                'region_code' => $location->getRegionCode(),
                'province_code' => $location->getProvinceCode() ?? 0
            ];
        }

        return $result;
    }
}
