<?php
declare(strict_types=1);

namespace Sway\DoveExpressShipping\Model\Action;

use Magento\Framework\DB\Transaction;
use Magento\Sales\Model\Convert\Order;
use Magento\Sales\Model\Order\Shipment;
use Magento\Sales\Model\Order\Shipment\TrackFactory;
use Psr\Log\LoggerInterface;
use Sway\DoveExpressShipping\Helper\DoveExpressConfig;
use Sway\DoveExpressShipping\Model\HistoryFactory;
use Sway\DoveExpressShipping\Model\Rest\Common\BillCreate;
use Sway\DoveExpressShipping\Model\Rest\Common\BillTracking;

abstract class Bill
{
    /**
     * @var LoggerInterface
     */
    protected LoggerInterface $logger;

    /**
     * @var DoveExpressConfig
     */
    protected DoveExpressConfig $doveExpressConfig;

    /**
     * @var BillCreate
     */
    protected BillCreate $billCreate;

    /**
     * @var BillTracking
     */
    protected BillTracking $billTracking;

    /**
     * @var HistoryFactory
     */
    protected HistoryFactory $historyFactory;

    /**
     * @var Shipment
     */
    protected Shipment $shipment;

    /**
     * @var TrackFactory
     */
    protected TrackFactory $trackFactory;

    /**
     * @var Order
     */
    protected Order $convertOrder;

    /**
     * @var Transaction
     */
    protected Transaction $transaction;

    /**
     * Bill constructor.
     * @param LoggerInterface $logger
     * @param DoveExpressConfig $doveExpressConfig
     * @param BillCreate $billCreate
     * @param BillTracking $billTracking
     * @param HistoryFactory $historyFactory
     * @param Shipment $shipment
     * @param TrackFactory $trackFactory
     * @param Order $convertOrder
     * @param Transaction $transaction
     */
    public function __construct(
        LoggerInterface $logger,
        DoveExpressConfig $doveExpressConfig,
        BillCreate $billCreate,
        BillTracking $billTracking,
        HistoryFactory $historyFactory,
        Shipment $shipment,
        TrackFactory $trackFactory,
        Order $convertOrder,
        Transaction $transaction
    ) {
        $this->logger = $logger;
        $this->doveExpressConfig = $doveExpressConfig;
        $this->billCreate = $billCreate;
        $this->billTracking = $billTracking;
        $this->historyFactory = $historyFactory;
        $this->shipment = $shipment;
        $this->trackFactory = $trackFactory;
        $this->convertOrder = $convertOrder;
        $this->transaction = $transaction;
    }
}
