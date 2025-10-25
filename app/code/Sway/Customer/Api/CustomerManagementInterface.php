<?php

namespace Sway\Customer\Api;

interface CustomerManagementInterface
{
    /**
     * GET for wishlist api
     * @param string $customerId
     * @return array
     */
    public function getWishList($customerId);

    /**
     * @param  \Magento\Framework\Api\Data\ImageContentInterface $image
     * @param  string $customerId
     * @return \Magento\Customer\Api\Data\CustomerInterface
     */
    public function saveProfilePicture(\Magento\Framework\Api\Data\ImageContentInterface $image, $customerId);

    /**
     * @param  string $customerId
     * @return \Magento\Customer\Api\Data\CustomerInterface
     */
    public function removeProfilePicture($customerId);
}
