<?php
declare(strict_types=1);

namespace Sway\AddressPopup\Observer;

use Magento\Checkout\Model\Session;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Magento\Framework\Exception\LocalizedException;
use Sway\Checkout\Api\MultiShippingInformationManagementInterface;

/**
 * Class Sway\AddressPopup\Observer\CartProductAddAfter
 */
class CartProductAddAfter implements ObserverInterface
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

        /** @var \Magento\Quote\Model\Quote\Item $quoteItem */
        $quoteItem = $observer->getEvent()->getQuoteItem();
        $customWeight = 0;
        $customOptionId = 0;
        $swayCustomData = $product->getData('sway_custom_data');
        $options = $swayCustomData['sway_product_custom_options'];
        $optionsJson = $options ? json_encode($options) : null;
        if (!empty($options)) {
            foreach ($options as $key => $option) {
                $customOptionId = $option;
            }
        }
        if ($product->getData('has_options') && $product->getData('required_options') && $customOptionId > 0) {
            foreach ($product->getOptions() as $o) {
                foreach ($o->getValues() as $value) {
                    if ($value->getData('option_type_id') == $customOptionId) {
                        $customWeight = $value->getData('custom_weight');
                    }
                }
            }
        }
        try {
            $addressId = $swayCustomData['selected_shipping_address'];
            $quoteItem->setData('selected_shipping_address_id', $addressId);
            $quoteItem->setData('selected_custom_option_id',$optionsJson);
            $quoteItem->setData('custom_weight', $customWeight);
        } catch (\Exception $e) {
        }
    }
}
