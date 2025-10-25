<?php
declare(strict_types=1);

namespace Sway\Customer\Model\Address\Attribute\Source;

/**
 * Class Sway\Customer\Model\Address\Source\RegionCode
 */
class DistrictCode extends AbstractSource
{
    /**
     * Retrieve All options
     *
     * @return array
     */
    public function getAllOptions()
    {
        if (!$this->_options) {
            $this->_options = $this->getDistrictOptions();
        }
        return $this->_options;
    }
}
