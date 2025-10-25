<?php
declare(strict_types=1);

namespace Sway\Customer\Block\Widget;

use Magento\Customer\Api\CustomerMetadataInterface;
use Magento\Customer\Api\Data\CustomerInterface;
use Magento\Customer\Block\Widget\AbstractWidget;
use Magento\Customer\Helper\Address;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\UrlInterface;
use Magento\Framework\View\Element\Template\Context;

/**
 * Widget for showing customer image.
 *
 * @method CustomerInterface getObject()
 * @method CustomerImage setObject(CustomerInterface $customer)
 *
 * @SuppressWarnings(PHPMD.DepthOfInheritance)
 */
class CustomerImage extends AbstractWidget
{
    /**
     * CustomerImage constructor.
     * @param Context $context
     * @param Address $addressHelper
     * @param CustomerMetadataInterface $customerMetadata
     * @param array $data
     */
    public function __construct(
        Context $context,
        Address $addressHelper,
        CustomerMetadataInterface $customerMetadata,
        array $data = []
    ) {
        parent::__construct(
            $context,
            $addressHelper,
            $customerMetadata,
            $data
        );
    }

    /**
     * @inheritdoc
     */
    public function _construct()
    {
        parent::_construct();

        // default template location
        $this->setTemplate('Sway_Customer::widget/customerImage.phtml');
    }

    /**
     * @return string
     * @throws NoSuchEntityException
     */
    public function getCustomerImageUrl()
    {
        $mediaUrl = $this ->_storeManager->getStore()->getBaseUrl(UrlInterface::URL_TYPE_MEDIA);
        $customerUrl = $this->getObject()->getCustomAttribute('sway_customer_profile_picture');
        if ($customerUrl) {
            return $mediaUrl . $customerUrl->getValue();
        }

        return '';
    }
}
