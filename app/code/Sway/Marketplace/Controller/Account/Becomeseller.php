<?php

namespace Sway\Marketplace\Controller\Account;

use Magento\Framework\Exception\NotFoundException;
use Webkul\Marketplace\Controller\Account\Becomeseller as AccountBecomeseller;

class Becomeseller extends AccountBecomeseller
{
    public function execute()
    {
        throw new NotFoundException(__('')); 
    }
}
