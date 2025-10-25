<?php
declare(strict_types=1);

namespace Sway\DoveExpressShipping\Model\StorePickup\Options;

use Magento\Framework\Data\OptionSourceInterface;
use Sway\DoveExpressShipping\Model\ResourceModel\PickupLocation\Collection;
use Sway\DoveExpressShipping\Model\ResourceModel\PickupLocation\CollectionFactory;

class ProvincesOptions implements OptionSourceInterface
{
    /**
     * @var CollectionFactory
     */
    protected CollectionFactory $collectionFactory;

    /**
     * ProvincesOptions constructor.
     * @param CollectionFactory $collectionFactory
     */
    public function __construct(
        CollectionFactory $collectionFactory
    ) {
        $this->collectionFactory = $collectionFactory;
    }

    /**
     * @return array[]
     */
    public function toOptionArray()
    {
        $options = [
            [
                'label' => __('None'),
                'value' => '',
            ],
        ];

        $provinces = $this->getProvinces();

        if ($provinces->count() > 0) {
            foreach ($provinces as $province) {
                $options[] = [
                    'label' => $province->getData('name'),
                    'value' => $province->getData('code'),
                ];
            }
        }

        return $options;
    }

    /**
     * @return Collection
     */
    private function getProvinces(): Collection
    {
        return $this->collectionFactory->create()
            ->addFieldToSelect('*')
            ->addFieldToFilter('type', 'province')
            ->addFieldToFilter('code', ['gt' => 0])
            ->addFieldToFilter('province_code', 0);
    }

}
