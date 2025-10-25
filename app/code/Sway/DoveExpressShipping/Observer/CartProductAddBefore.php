<?php
declare(strict_types=1);

namespace Sway\DoveExpressShipping\Observer;

use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Magento\Framework\Exception\LocalizedException;

/**
 * Class Sway\DoveExpressShipping\Observer\CartProductAddBefore
 */
class CartProductAddBefore implements ObserverInterface
{
    /**
     * @var \Sway\DoveExpressShipping\Model\Rest\Common\CustomerBasedPricingHandler
     */
    private $customerBasedPricingHandler;

    /**
     * @param \Sway\DoveExpressShipping\Model\Rest\Common\CustomerBasedPricingHandler $customerBasedPricingHandler
     */
    public function __construct(
        \Sway\DoveExpressShipping\Model\Rest\Common\CustomerBasedPricingHandler $customerBasedPricingHandler
    ) {
        $this->customerBasedPricingHandler = $customerBasedPricingHandler;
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
        $availableMethods = $this->customerBasedPricingHandler->getAvailableMethodByShippingAddress(
            $product,
            $requestInfo['selected_shipping_address']
        );
        if (!count($availableMethods)) {
            throw new LocalizedException(__('Không thể ship đến địa chỉ này, vui lòng chọn địa chỉ ship khác'));
        }
    }
}
