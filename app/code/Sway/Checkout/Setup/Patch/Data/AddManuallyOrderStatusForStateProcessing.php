<?php

namespace Sway\Checkout\Setup\Patch\Data;


use Magento\Framework\Setup\Patch\DataPatchInterface;
use Magento\Framework\Setup\Patch\PatchRevertableInterface;
use Magento\Sales\Model\ResourceModel\Order\Status;
use Magento\Sales\Model\Order\StatusFactory;
use Magento\Framework\Setup\ModuleDataSetupInterface;
use Sway\Checkout\Const\OrderStatus as ConstOrderStatus;

/**
 * Class to add Manually Closed order status
 */
class AddManuallyOrderStatusForStateProcessing implements DataPatchInterface, PatchRevertableInterface
{
    const LIST_STATUS_PROCESSING = ['need_confirm','delivering'];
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
        foreach (ConstOrderStatus::ORDER_STATUS_CUSTOM as $status => $statusLabel) {
            $manuallyStatus = $this->orderStatusFactory->create();
            $manuallyStatus->setStatus($status);
            $manuallyStatus->setLabel($statusLabel);
            // save the custom order status
            $this->orderStatusResourceModel->save($manuallyStatus);
            switch ($status){
                case "need_confirm":
                    $this->orderStatusResourceModel->assignState(
                        $status,
                        ConstOrderStatus::STATES_PROCESSING,
                        1,
                        true
                    );
                    break;
                case "delivering":
                    $this->orderStatusResourceModel->assignState(
                        $status,
                        ConstOrderStatus::STATES_COMPLETE,
                        1,
                        true
                    );
                    break;
                case "successful_delivery":
                    $this->orderStatusResourceModel->assignState(
                        $status,
                        ConstOrderStatus::STATES_COMPLETE,
                        0,
                        true
                    );
                    break;
                default:
                    break;
            }
            // assign the custom order status to state

        }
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
