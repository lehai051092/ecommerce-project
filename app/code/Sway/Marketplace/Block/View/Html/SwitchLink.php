<?php

namespace Sway\Marketplace\Block\View\Html;

class SwitchLink extends \Magento\Customer\Block\Account\Customer
{
    protected $wkHelper;

    public function __construct(
        \Magento\Framework\View\Element\Template\Context $context,
        \Magento\Framework\App\Http\Context $httpContext,
        \Webkul\Marketplace\Helper\Data $wkHelper,
        array $data = []
    )
    {
        parent::__construct($context, $httpContext, $data);
        $this->wkHelper = $wkHelper;
    }

    public function getIsSeller()
    {
        return $this->wkHelper->isSeller();
    }
}
