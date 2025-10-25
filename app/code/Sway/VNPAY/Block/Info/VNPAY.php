<?php
declare(strict_types=1);

namespace Sway\VNPAY\Block\Info;

use Magento\Backend\App\Area\FrontNameResolver;
use Magento\Framework\Exception\LocalizedException;

/**
 * Class Sway\VNPAY\Block\Info\VNPAY
 */
class VNPAY extends \Magento\Payment\Block\Info
{
    /**
     * Get specific information for the invoice pdf.
     *
     * @return array
     * @throws LocalizedException
     */
    public function getSpecificInformation(): array
    {
        /** @var \Magento\Sales\Model\Order\Payment $info */
        $info = $this->getInfo();
        $additionalInformation = $info->getAdditionalInformation();
        if (!$this->isAdmin()) {
            return [];
        }
        return [
            'Bank Code' => $additionalInformation['vnp_BankCode'] ?? '',
            'Bank Tran No' => $additionalInformation['vnp_BankTranNo'] ?? '',
            'Card Type' => $additionalInformation['vnp_CardType'] ?? '',
            'Transaction No' => $additionalInformation['vnp_TransactionNo'] ?? '',
            'Txn Ref' => $additionalInformation['vnp_TxnRef'] ?? '',
            'Order Info' => $additionalInformation['vnp_OrderInfo'] ?? '',
        ];
    }

    /**
     * @return bool
     * @throws LocalizedException
     */
    public function isAdmin()
    {
        $areaCode = $this->_appState->getAreaCode();

        return $areaCode == FrontNameResolver::AREA_CODE;
    }
}
