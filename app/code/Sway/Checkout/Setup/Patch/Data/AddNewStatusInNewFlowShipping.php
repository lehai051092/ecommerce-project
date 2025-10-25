<?php

namespace Sway\Checkout\Setup\Patch\Data;

use Magento\Framework\Setup\ModuleDataSetupInterface;
use Magento\Framework\Setup\Patch\DataPatchInterface;
use Magento\Framework\Setup\Patch\PatchRevertableInterface;
use Magento\Sales\Model\Order\StatusFactory;
use Magento\Sales\Model\ResourceModel\Order\Status;
use Sway\Checkout\Const\OrderStatus as ConstOrderStatus;

class AddNewStatusInNewFlowShipping implements DataPatchInterface, PatchRevertableInterface
{

    public const ORDER_STATUS_NEW = [
        "waiting_delivery" => "Chờ lấy hàng",
        "delivering" => "Đang giao hàng"
    ];
    /**
     * @var Status
     */
    private $orderStatusResourceModel;

    /**
     * @var StatusFactory
     */
    private $orderStatusFactory;

    /**
     * @var ModuleDataSetupInterface
     */
    private $moduleDataSetup;

    /**
     * @param Status $orderStatusResourceModel
     * @param StatusFactory $orderStatusFactory
     * @param ModuleDataSetupInterface $moduleDataSetup
     */
    public function __construct(
        Status                   $orderStatusResourceModel,
        StatusFactory            $orderStatusFactory,
        ModuleDataSetupInterface $moduleDataSetup
    ) {
        $this->orderStatusResourceModel = $orderStatusResourceModel;
        $this->orderStatusFactory = $orderStatusFactory;
        $this->moduleDataSetup = $moduleDataSetup;
    }

    /**
     * {@inheritdoc}
     */
    public function apply()
    {
        $this->moduleDataSetup->getConnection()->startSetup();
        foreach (self::ORDER_STATUS_NEW as $status => $statusLabel) {
            $manuallyStatus = $this->orderStatusFactory->create();
            $manuallyStatus->setStatus($status);
            $manuallyStatus->setLabel($statusLabel);
            // save the custom order status
            $this->orderStatusResourceModel->save($manuallyStatus);
            $this->orderStatusResourceModel->assignState(
                $status,
                ConstOrderStatus::STATES_PROCESSING,
                0,
                true
            );
            // assign the custom order status to state

        }
        $this->orderStatusResourceModel->unassignState(
            "delivering",
            "complete"
        );
        $this->orderStatusResourceModel->assignState(
            "successful_delivery",
            "complete",
            1,
            true
        );

        $this->moduleDataSetup->getConnection()->endSetup();

    }

    /**
     * {@inheritdoc}
     */
    public static function getDependencies()
    {
        return [];
    }

    /**
     * {@inheritdoc}
     */
    public function revert() {

    }

    /**
     * {@inheritdoc}
     */
    public function getAliases()
    {
        return [];
    }
}
