<?php
declare(strict_types=1);

namespace Sway\Customer\Model\Address\Attribute\Source;

use Sway\VietnamLocation\Model\ResourceModel\VietnamLocation\CollectionFactory;

/**
 * Class Sway\Customer\Model\Address\Source\AbstractSource
 */
abstract class AbstractSource extends \Magento\Eav\Model\Entity\Attribute\Source\AbstractSource
{
    /**
     * @var \Sway\Customer\Helper\data
     */
    protected $helper;

    /**
     * @param \Sway\Customer\Helper\data $helper
     */
    public function __construct(
        \Sway\Customer\Helper\Data $helper
    ) {
        $this->helper = $helper;
    }

    /**
     * @return array
     */
    public function getProvinceOptions()
    {
        $result = [
            [
                'label' => ' ',
                'value' => ''
            ]
        ];
        foreach ($this->helper->getProvinceDataByType('province') as $province) {
            $result[] = [
                'value' => $province->getCode(),
                'label' => $province->getName()
            ];
        }

        return $result;
    }

    /**
     * @return array
     */
    public function getDistrictOptions()
    {
        $result = [
            [
                'label' => ' ',
                'value' => ''
            ]
        ];
        foreach ($this->helper->getProvinceDataByType('district') as $province) {
            $result[] = [
                'value' => $province->getCode(),
                'label' => $province->getName()
            ];
        }

        return $result;
    }

    /**
     * @return array
     */
    public function getWardOptions()
    {
        $result = [
            [
                'label' => ' ',
                'value' => ''
            ]
        ];
        foreach ($this->helper->getProvinceDataByType('ward') as $province) {
            $result[] = [
                'value' => $province->getCode(),
                'label' => $province->getName()
            ];
        }

        return $result;
    }

}
