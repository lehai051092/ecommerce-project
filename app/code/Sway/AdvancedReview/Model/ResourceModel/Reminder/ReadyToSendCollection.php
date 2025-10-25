<?php

namespace Sway\AdvancedReview\Model\ResourceModel\Reminder;

use Sway\AdvancedReview\Api\Data\ReminderInterface;
use Sway\AdvancedReview\Model\OptionSource\Reminder\Status;

class ReadyToSendCollection extends Collection
{
    /**
     * @return $this
     */
    public function execute()
    {
        $this->addFieldToFilter(ReminderInterface::STATUS, Status::WAITING);
        $this->getSelect()->where(ReminderInterface::SEND_DATE . '< NOW()');

        return $this;
    }
}
