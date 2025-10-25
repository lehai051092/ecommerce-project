<?php

namespace Sway\OrderComments\Model;

use Sway\OrderComments\Api\Data\PaymentExtensionInterface;
use Magento\Framework\Api\AbstractExtensibleObject;
class PaymentExtension extends AbstractExtensibleObject implements PaymentExtensionInterface
{
    /**
     * {@inheritdoc}
     */
    public function getComments()
    {
        return $this->_get('comments');
    }

    /**
     * {@inheritdoc}
     */
    public function setComments($comments)
    {
        return $this->setData('comments', $comments);
    }
}
