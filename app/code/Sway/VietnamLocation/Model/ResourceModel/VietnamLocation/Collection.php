<?php
/**
 * Copyright ©  All rights reserved.
 * See COPYING.txt for license details.
 */
declare(strict_types=1);

namespace Sway\VietnamLocation\Model\ResourceModel\VietnamLocation;

use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;

class Collection extends AbstractCollection
{

    /**
     * @inheritDoc
     */
    protected $_idFieldName = 'vietnamlocation_id';

    /**
     * @inheritDoc
     */
    protected function _construct()
    {
        $this->_init(
            \Sway\VietnamLocation\Model\VietnamLocation::class,
            \Sway\VietnamLocation\Model\ResourceModel\VietnamLocation::class
        );
    }
}

