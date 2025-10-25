<?php

namespace Sway\PrepaymentDeposit\Api;

interface DepositInterface
{
    /**
     * POST Update deposit
     * @param int $customerId
     * @return int|null
     */
    public function update($customerId);
}
