<?php
declare(strict_types=1);

namespace Sway\SplitOrder\Logger;

use Monolog\Logger;

/**
 * Class Sway\SplitOrder\Logger\Handler
 */
class Handler extends \Magento\Framework\Logger\Handler\Base
{
    /**
     * Logging level
     * @var int
     */
    protected $loggerType = Logger::INFO;

    /**
     * File name
     * @var string
     */
    protected $fileName = '/var/log/split-order.log';
}
