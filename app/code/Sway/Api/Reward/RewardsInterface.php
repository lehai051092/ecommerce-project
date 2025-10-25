<?php

namespace Sway\Api\Reward;

interface RewardsInterface
{
    /**
     * POST api apply rewards in cart
     * @param int $customerId
     * @return int|null
     */
    public function apply($customerId);

    /**
     * GET api rewards transactions
     * @param int $customerId
     * @return int|null
     */
    public function getTransactions($customerId);
}
