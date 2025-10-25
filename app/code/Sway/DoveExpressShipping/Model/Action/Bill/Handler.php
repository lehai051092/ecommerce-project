<?php
declare(strict_types=1);

namespace Sway\DoveExpressShipping\Model\Action\Bill;

use Exception;
use Magento\Framework\Exception\LocalizedException;

class Handler
{
    /**
     * @var Create
     */
    protected Create $billCreate;

    /**
     * @var Tracking
     */
    protected Tracking $billTracking;

    /**
     * Handler constructor.
     * @param Create $billCreate
     * @param Tracking $billTracking
     */
    public function __construct(
        Create $billCreate,
        Tracking $billTracking

    ) {
        $this->billCreate = $billCreate;
        $this->billTracking = $billTracking;
    }

    /**
     * @param $group
     * @throws LocalizedException
     * @throws Exception
     */
    public function execute($group)
    {
        switch ($group) {
            case 'dove_express_create_bill':
                $this->billCreate->execute();
                break;
            case 'dove_express_tracking_bill':
                $this->billTracking->execute();
                break;
            default:
                break;
        }
    }
}
