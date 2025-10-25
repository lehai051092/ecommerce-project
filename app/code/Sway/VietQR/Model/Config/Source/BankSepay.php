<?php

namespace Sway\VietQR\Model\Config\Source;

use Magento\Framework\Option\ArrayInterface;

class BankSepay implements ArrayInterface
{
    /**
     * Return array of options as value-label pairs
     *
     * @return array
     */
    public function toOptionArray()
    {
        $url = "https://qr.sepay.vn/banks.json";
        $jsonData = file_get_contents($url);
        $configData = [];
        $dataBankJson = json_decode($jsonData, true);
        if ($dataBankJson && array_key_exists('data',$dataBankJson)) {
            foreach ($dataBankJson['data'] as $bank) {
                if ($bank['supported']) {
                    $configData[] =  ['value' => $bank['short_name'], 'label' =>  $bank['name']];
                }
            }
        } else {
            $configData =  [
                ['value' => 'OCB', 'label' => __('Ngân hàng TMCP Phương Đông')],
                ['value' => 'KienLongBank', 'label' => __('Ngân hàng TMCP Kiên Long')],
                ['value' => 'MSB', 'label' => __('Ngân hàng TMCP Hàng Hải')],
            ];
        }
        return $configData;
    }
}
