<?php
declare(strict_types=1);

namespace Sway\DoveExpressShipping\Model\Config\Source;

use Magento\Framework\Option\ArrayInterface;

class BillPayment implements ArrayInterface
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
                'value' => 1,
                'label' => __('Thanh toán ngay -Tiền mặt.')
            ],
            [
                'value' => 2,
                'label' => __('Thanh toán sau - Cuối tháng.')
            ],
            [
                'value' => 3,
                'label' => __('Thanh toán đầu nhận - Người nhận.')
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
            1 => __('Thanh toán ngay -Tiền mặt.'),
            2 => __('Thanh toán sau - Cuối tháng.'),
            3 => __('Thanh toán đầu nhận - Người nhận.'),
        ];
    }
}
