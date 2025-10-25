<?php
declare(strict_types=1);

namespace Sway\PrepaymentDeposit\Model\Product\Attribute\Source;

use Sway\PrepaymentDeposit\Helper\Data;

/**
 * Class Sway\PrepaymentDeposit\Model\Product\Attribute\Source\DepositType
 */
class DepositType extends \Magento\Eav\Model\Entity\Attribute\Source\AbstractSource
{
    /**
     * getAllOptions
     *
     * @return array
     */
    public function getAllOptions()
    {
        $this->_options = [
            [
                'label' => __('No'),
                'value' => Data::DEPOSIT_NOT_ALLOWED
            ],
            [
                'label' => __('Fixed Value'),
                'value' => Data::DEPOSIT_TYPE_FIXED
            ],
            [
                'label' => __('Percent Value'),
                'value' => Data::DEPOSIT_TYPE_PERCENT
            ]
        ];

        return $this->_options;
    }
}
