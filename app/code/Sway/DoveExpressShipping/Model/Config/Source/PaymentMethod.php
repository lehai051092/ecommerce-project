<?php
declare(strict_types=1);

namespace Sway\DoveExpressShipping\Model\Config\Source;

use Magento\Framework\Option\ArrayInterface;

class PaymentMethod implements ArrayInterface
{
    /**
     * Options getter
     *
     * @return array
     */
    public function toOptionArray()
    {
        return [
            [
                'value' => 0,
                'label' => __('Lựa Chọn')
            ],
            [
                'value' => 1,
                'label' => __('Thanh toán ngay')
            ],
            [
                'value' => 2,
                'label' => __('Thanh toán sau')
            ],
            [
                'value' => 3,
                'label' => __('Thanh toán đầu nhận')
            ],
        ];
    }

    /**
     * Get options in "key-value" format
     *
     * @return array
     */
    public function toArray()
    {
        return [
            0 => __('Lựa Chọn'),
            1 => __('Thanh toán ngay'),
            2 => __('Thanh toán sau'),
            3 => __('Thanh toán đầu nhận'),
        ];
    }
}
