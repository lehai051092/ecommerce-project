<?php

namespace Sway\DoveExpressShipping\Model;

class Rates extends \Magento\Framework\Model\AbstractModel
{

    public function _construct()
    {
        $this->_init(\Sway\DoveExpressShipping\Model\ResourceModel\Rates::class);
    }
}
