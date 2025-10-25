<?php
declare(strict_types=1);

namespace Sway\Customer\Model\Address\Attribute\Source;

/**
 * Class Sway\Customer\Model\Address\Source\RegionCode
 */
class ProvinceCode extends AbstractSource
{
    /**
     * @var array
     */
    protected $_options;

    /**
     * Retrieve All options
     *
     * @return array
     */
    public function getAllOptions()
    {
        if (!$this->_options) {
            $this->_options = $this->getProvinceOptions();
        }
        return $this->_options;
    }
}
