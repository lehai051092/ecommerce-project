<?php
declare(strict_types=1);

namespace Sway\Customer\Model\Address\Attribute\Source;

/**
 * Class Sway\Customer\Model\Address\Source\RegionCode
 */
class WardCode extends AbstractSource
{
    /**
     * Retrieve All options
     *
     * @return array
     */
    public function getAllOptions()
    {
        if (!$this->_options) {
            $this->_options = $this->getWardOptions();
        }
        return $this->_options;
    }
}
