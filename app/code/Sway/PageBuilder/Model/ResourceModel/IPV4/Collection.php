<?php
/**
 * Copyright ©  All rights reserved.
 * See COPYING.txt for license details.
 */
declare(strict_types=1);

namespace Sway\PageBuilder\Model\ResourceModel\IPV4;

use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;

class Collection extends AbstractCollection
{

    /**
     * @inheritDoc
     */
    protected $_idFieldName = 'ipv4_id';

    /**
     * @inheritDoc
     */
    protected function _construct()
    {
        $this->_init(
            \Sway\PageBuilder\Model\IPV4::class,
            \Sway\PageBuilder\Model\ResourceModel\IPV4::class
        );
    }
}
