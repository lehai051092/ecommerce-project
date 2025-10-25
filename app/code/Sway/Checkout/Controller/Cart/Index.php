<?php

namespace Sway\Checkout\Controller\Cart;

use Magento\Checkout\Controller\Cart\Index as CartIndex;

class Index extends CartIndex
{
    protected $resultRedirect; 

    public function __construct(
        \Magento\Framework\App\Action\Context $context,
        \Magento\Framework\App\Config\ScopeConfigInterface $scopeConfig,
        \Magento\Checkout\Model\Session $checkoutSession,
        \Magento\Store\Model\StoreManagerInterface $storeManager,
        \Magento\Framework\Data\Form\FormKey\Validator $formKeyValidator,
        \Magento\Checkout\Model\Cart $cart,
        \Magento\Framework\View\Result\PageFactory $resultPageFactory,
        \Magento\Framework\Controller\Result\Redirect $resultRedirect
    ) {
        parent::__construct($context, $scopeConfig, $checkoutSession, $storeManager, $formKeyValidator, $cart, $resultPageFactory);

        $this->resultRedirect = $resultRedirect;
    }

    public function execute()
    {
        return  $this->resultRedirect->setPath('');
    }
}
