<?php
declare(strict_types=1);

namespace Sway\AdvancedPermissions\Observer\Admin;

use Magento\Catalog\Api\ProductRepositoryInterface;
use Magento\Customer\Api\CustomerRepositoryInterface;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Sway\AdvancedPermissions\Helper\Data;

/**
 * Class Sway\AdvancedPermissions\Observer\Admin\ActionPredispatchCatalogObserver
 */
class ActionPredispatchCatalogObserver implements ObserverInterface
{
    /**
     * @var Data
     */
    private $helper;
    /**
     * @var ProductRepositoryInterface
     */
    private $productRepository;

    /**
     * @param ProductRepositoryInterface $productRepository
     * @param Data $helper
     */
    public function __construct(
        \Magento\Catalog\Api\ProductRepositoryInterface $productRepository,
        \Sway\AdvancedPermissions\Helper\Data $helper
    ) {
        $this->productRepository = $productRepository;
        $this->helper = $helper;
    }

    public function execute(Observer $observer)
    {
        /** @var RequestInterface $request */
        $request = $observer->getRequest();
        $id = 0;
        $currentAdminId = $this->helper->getCurrentUserId();

        $actions = ['edit', 'save'];

        if ($request->getControllerName() == 'product' && in_array($request->getActionName(), $actions)) {
            $id = $request->getParam('id');
        }

        if ($id) {
            if ($this->helper->isAllowed(Data::RESOURCE_ACCESS_ALL_CUSTOMER)) {
                return;
            }
            $customer = $this->productRepository->getById($id);
            $attr = $customer->getCustomAttribute(Data::AGENCY_ID_FIELD_NAME);
            $agencyId =  $attr ? $attr->getValue() : null;
            if ($agencyId !== $currentAdminId) {
                $this->helper->redirectHome();
            }
        }
    }
}
