<?php

namespace Sway\Customer\Api;

interface AddressManagementInterface
{
    /**
     * Add new customer address api
     * @param integer $customerId
     * @return boolean
     */
    public function addNewAddress($customerId);

    /**
     * Update an address api
     * @param string $addressId
     * @return boolean
     */
    public function updateAddress($addressId);
}
