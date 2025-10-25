<?php
declare(strict_types=1);

namespace Sway\DoveExpressShipping\Cron;

use Psr\Log\LoggerInterface;
use \Sway\DoveExpressShipping\Model\Action\Bill\Handler as BillHandler;

abstract class Handler
{
    protected string $group = '';

    /**
     * @var LoggerInterface
     */
    protected $logger;

    /**
     * @var BillHandler
     */
    protected $handler;

    /**
     * Handle constructor.
     * @param LoggerInterface $logger
     * @param BillHandler $handler
     */
    public function __construct(
        LoggerInterface $logger,
        BillHandler $handler
    ) {
        $this->logger = $logger;
        $this->handler = $handler;
    }

    abstract public function execute();
}
