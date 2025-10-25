<?php
declare(strict_types=1);

namespace Sway\AddressPopup\Observer;

use Magento\Checkout\Model\Session;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Magento\Framework\Exception\LocalizedException;
use Sway\Checkout\Api\MultiShippingInformationManagementInterface;

/**
 * Class Sway\DoveExpressShipping\Observer\CartProductAddBefore
 */
class CartProductAddBefore implements ObserverInterface
{
    /**
     * @var Session
     */
    private $session;

    /**
     * @var MultiShippingInformationManagementInterface
     */
    private $informationShippingManagement;

    /**
     * @param Session $session
     * @param MultiShippingInformationManagementInterface $informationShippingManagement
     */
    public function __construct(
        Session $session,
        MultiShippingInformationManagementInterface $informationShippingManagement
    ) {
        $this->session = $session;
        $this->informationShippingManagement = $informationShippingManagement;
    }

    /**
     * @param  Observer $observer
     * @return void
     * @throws LocalizedException
     */
    public function execute(Observer $observer)
    {
        /** @var \Magento\Catalog\Model\Product $product */
        $product = $observer->getEvent()->getProduct();

        /** @var \Magento\Framework\Dataobject $requestInfo */
        $requestInfo = $observer->getEvent()->getInfo();

        try {
            $addressId = $requestInfo['selected_shipping_address'];
            $options = $requestInfo['options'] ?? [];
            $customOptions = [
                "selected_shipping_address" => $addressId,
                "sway_product_custom_options" => $options
            ];
            $product->setData('sway_custom_data', $customOptions);
        } catch (\Exception $e) {

        }
    }
}
