<?php
declare(strict_types=1);

namespace Sway\DoveExpressShipping\Model\Rest\Common;

use Magento\Sales\Model\Order;
use Sway\DoveExpressShipping\Model\Rest\Rest;

class BillCreate extends Rest
{
    /**
     * @param $order
     * @return array|null
     */
    public function execute($order)
    {
        $result = [];

        if (!$this->doveExpressConfig->isActive() || !$this->doveExpressConfig->getCreateBillConfig()->isActive()) {
            return null;
        }

        $postData = $this->prepareData($order);
        $billData = $this->sendPostRequest($postData, $this->doveExpressConfig->getCreateBillConfig()->getApiEndpoint());

        if ($billData['success']) {
            $result['request'] = $postData;
            $result['body'] = $billData['body'];
            return $result;
        }

        return null;
    }

    /**
     * @param $order
     * @return array
     */
    private function prepareData($order)
    {
        /**
         * @var Order $order
         */
        $marketplaceOrder = $this->getMarketplaceOrderById($order->getId());
        $seller = $this->getMarketplaceSellerBySellerId($marketplaceOrder->getData('seller_id'));
        $marketplaceStorePickup = $this->getPickupLocationById($seller->getData('store_pickup'));
        $orderShippingAddress = $order->getShippingAddress();
        $customerAddressCode = $this->handleAddressCode($order->getData('ward_code'));

        return [
            "C_TENKH" => $seller->getData('shop_title'),
            "C_TELGUI" => $seller->getData('contact_number'),
            "C_DIACHIGUI" => $seller->getData('company_locality'),
            "FK_QUANHUYENGUI" => $marketplaceStorePickup->getData('code'),
            "C_NGUOINHAN" => $orderShippingAddress->getFirstname() . ' ' . $orderShippingAddress->getLastname(),
            "C_TELNHAN" => $orderShippingAddress->getTelephone(),
            "C_DIACHINHAN" => $orderShippingAddress->getStreet()[0],
            "FK_QUANHUYEN" => $customerAddressCode,
            "C_BILL_KH" => ($this->doveExpressConfig->getCreateBillConfig()->getCBillCheck()) ? $order->getIncrementId() : '',
            "C_BILL_CHECK" => $this->doveExpressConfig->getCreateBillConfig()->getCBillCheck(),
            "C_KHOILUONG" => $order->getWeight(),
            "C_GHICHUBATBUOC" => $this->doveExpressConfig->getCreateBillConfig()->getCBillNote(),
            "C_NOIDUNG" => $this->doveExpressConfig->getCreateBillConfig()->getCBillContent(),
            "C_TIENTHUHO" => "",
            "C_GIATRIHANGHOA" => "",
            "C_HINHTHUCTT" => $this->doveExpressConfig->getCreateBillConfig()->getCBillPayment()
        ];
    }
}
