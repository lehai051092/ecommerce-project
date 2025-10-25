<?php
declare(strict_types=1);

namespace Sway\Customer\Model\Address\Attribute\Source;

/**
 * Class Sway\Customer\Model\Address\Source\RegionCode
 */
class RegionCode extends AbstractSource
{
    /**
     * Retrieve All options
     *
     * @return array
     */
    public function getAllOptions()
    {
        return [
            [
                'label' => ' ',
                'value' => '',
            ]
        ];
    }
}
