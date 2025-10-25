<?php
declare(strict_types=1);

namespace Sway\Checkout\Model;

use Magento\Customer\Model\ResourceModel\Address\CollectionFactory;
use Magento\Framework\Exception\LocalizedException;
use Magento\Quote\Api\CartRepositoryInterface;
use Sway\Checkout\Helper\Checkout;

/**
 * Class Sway\Checkout\Model\QuoteManagement
 */
class QuoteManagement implements \Sway\Checkout\Api\QuoteManagementInterface
{
    /**
     * @var \Magento\Customer\Model\ResourceModel\Address\CollectionFactory
     */
    private $collectionFactory;

    /**
     * @var \Magento\Quote\Api\CartRepositoryInterface
     */
    private $quoteRepository;

    /**
     * @var Checkout
     */
    private $checkout;

    /**
     * @param Checkout $checkout
     * @param CartRepositoryInterface $quoteRepository
     * @param CollectionFactory $collectionFactory
     */
    public function __construct(
        \Sway\Checkout\Helper\Checkout $checkout,
        \Magento\Quote\Api\CartRepositoryInterface $quoteRepository,
        \Magento\Customer\Model\ResourceModel\Address\CollectionFactory $collectionFactory
    ) {
        $this->checkout = $checkout;
        $this->quoteRepository = $quoteRepository;
        $this->collectionFactory = $collectionFactory;
    }

    /**
     * @param  string $cartId
     * @param  string $quoteItemId
     * @return \Magento\Customer\Api\Data\AddressInterface[]
     */
    public function getAvailableAddress($cartId, $quoteItemId)
    {
        $quote = $this->quoteRepository->get($cartId);
        $customerId = $quote->getCustomer()->getId();

        $quoteItem = $quote->getItemById($quoteItemId);
        if (!$quoteItem || !$quoteItem->getItemId()) {
            throw new LocalizedException(__("Quote item not exists!"));
        }

        $allowedProvinceCodes = $this->checkout->getItemAllowedProvinceCodes($quoteItem);

        $allowedDistrictCodes = $this->checkout->getItemAllowedDistrictCodes($quoteItem);
        $addressesCollection = $this->collectionFactory->create()->addAttributeToSelect('*')
            ->addFieldToFilter('parent_id', $customerId);

        if ($allowedProvinceCodes) {
            $addressesCollection->addAttributeToFilter('province_code', ['in' => $allowedProvinceCodes]);
        }

        if ($allowedDistrictCodes) {
            $addressesCollection->addAttributeToFilter('district_code', ['in' => $allowedDistrictCodes]);
        }

        $addresses = [];
        /** @var \Magento\Customer\Model\Address $address */
        foreach ($addressesCollection as $address) {
            $addresses[] = $address->getDataModel();
        }
        return $addresses;
    }
}
