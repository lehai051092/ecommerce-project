<?php
declare(strict_types=1);

namespace Sway\VietQR\Model\Config\Source;

use Exception;
use Magento\Framework\Option\ArrayInterface;
use Sway\VietQR\Model\Rest\VietQRApi;

class Banks implements ArrayInterface
{
    /**
     * @var VietQRApi
     */
    protected $vietQRApi;

    /**
     * @param VietQRApi $vietQRApi
     */
    public function __construct(
        VietQRApi $vietQRApi
    ) {
        $this->vietQRApi = $vietQRApi;
    }

    /**
     * @return array[]
     * @throws Exception
     */
    public function toOptionArray()
    {
        $banks = $this->vietQRApi->getBanks();
        $result = [
            [
                'value' => '',
                'label' => __('Please Selected')
            ]
        ];

        if ($banks) {
            foreach ($banks as $bank) {
                $result[] = [
                    'value' => $bank->bin,
                    'label' => $bank->shortName
                ];
            }
        }

        return $result;
    }
}
