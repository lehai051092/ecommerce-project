<?php

namespace Sway\Search\Api;

interface SearchManagementInterface
{
    /**
     * GET searching hot keyword api
     *
     * @return array
     */
    public function getHotKeyword();

    /**
     * GET searching history of user api
     *
     * @param int $customerId
     * @return array
     */
    public function getHistory($customerId);

    /**
     * DELETE searching history of user api
     *
     * @param int $customerId
     * @return boolean
     */
    public function deleteHistory($customerId);

    /**
     * GET searching products api
     *
     * @return mixed
     */
    public function searchProducts();
}
