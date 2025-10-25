<?php
/**
 * Copyright ©  All rights reserved.
 * See COPYING.txt for license details.
 */
declare(strict_types=1);

namespace Sway\DoveExpressShipping\Cron;

class Tracking extends Handler
{
    protected string $group = 'dove_express_tracking_bill';

    public function execute()
    {
        $this->handler->execute($this->group);

        return $this;
    }
}
