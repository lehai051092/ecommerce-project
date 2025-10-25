<?php
declare(strict_types=1);

namespace Sway\Checkout\Observer;

use Magento\Catalog\Api\ProductRepositoryInterface;
use Magento\Customer\Api\AddressRepositoryInterface;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Magento\Framework\Exception\NoSuchEntityException;

/**
 * Class Sway\Checkout\Observer\QuoteSubmitBefore
 */
class QuoteSubmitBefore implements ObserverInterface
{
    /**
     * @var \Magento\Customer\Api\AddressRepositoryInterface
     */
    private $addressRepository;

    /**
     * @param AddressRepositoryInterface $addressRepository
     */
    public function __construct(
        \Magento\Customer\Api\AddressRepositoryInterface $addressRepository
    ) {
        $this->addressRepository = $addressRepository;
    }

    /**
     * @param Observer $observer
     * @return void
     * @throws NoSuchEntityException
     */
    public function execute(Observer $observer)
    {
        /** @var \Magento\Quote\Model\Quote $quote */
        $quote = $observer->getEvent()->getQuote();

        /** @var \Magento\Sales\Model\Order $order */
        $order = $observer->getEvent()->getOrder();

        $addressId = 0;
        foreach ($quote->getAllVisibleItems() as $item) {
            $addressId = $item->getSelectedShippingAddressId();
        }
        if ($addressId) {
            $address = $this->addressRepository->getById($addressId);
            $province = $address->getCustomAttribute('province_code');
            $provinceCode = $province ? $province->getValue() : null;

            $district = $address->getCustomAttribute('district_code');
            $districtCode = $district ? $district->getValue() : null;

            $ward = $address->getCustomAttribute('ward_code');
            $wardCode = $ward ? $ward->getValue() : null;
            $order->setProvinceCode($provinceCode)
                ->setDistrictCode($districtCode)
                ->setWardCode($wardCode);
        }
    }
}
