<?php
declare(strict_types=1);

namespace Sway\Marketplace\Preference\Observer;

use Magento\Framework\Event\Observer;

class CatalogProductSaveAfterObserver extends \Webkul\Marketplace\Observer\CatalogProductSaveAfterObserver
{
    /**
     * Product save after event handler.
     *
     * @param Observer $observer
     */
    public function execute(Observer $observer)
    {
        try {
            $product = $observer->getProduct();
            $assginSellerData = $product->getAssignSeller();
            $productId = $observer->getProduct()->getId();
            $status = $observer->getProduct()->getStatus();

            $productCollection = $this->mpProductFactory->create()
                ->getCollection()
                ->addFieldToFilter(
                    'mageproduct_id',
                    $productId
                );
            if ($productCollection->getSize()) {
                foreach ($productCollection as $product) {
                    if ($status != $product->getStatus()) {
                        $product->setStatus($status)->save();
                    }
                }
            } elseif (
                is_array($assginSellerData)
                && isset($assginSellerData['seller_id'])
                && $assginSellerData['seller_id'] != ''
            ) {
                $sellerId = $assginSellerData['seller_id'];
                $mpProductModel = $this->mpProductFactory->create();
                $mpProductModel->setMageproductId($productId);

                $mpProductModel->setSellerId($sellerId);
                $mpProductModel->setStatus($product->getStatus());
                $mpProductModel->setAdminassign(1);
                $isApproved = 1;
                if ($product->getStatus() == 2 && $this->mpHelper->getIsProductApproval()) {
                    $isApproved = 0;
                }
                $mpProductModel->setIsApproved($isApproved);
                $mpProductModel->setCreatedAt($this->_date->gmtDate());
                $mpProductModel->setUpdatedAt($this->_date->gmtDate());
                $mpProductModel->save();
            } elseif (
                !is_array($assginSellerData)
                && empty($assginSellerData['seller_id'])
                && $this->mpHelper->isSeller()
            ) {
                $mpProductModel = $this->mpProductFactory->create();
                $mpProductModel->setMageproductId($productId);
                $mpProductModel->setSellerId($this->mpHelper->getCustomerId());
                $mpProductModel->setAdminassign(1);
                $mpProductModel->setIsApproved(0);
                $mpProductModel->setCreatedAt($this->_date->gmtDate());
                $mpProductModel->setUpdatedAt($this->_date->gmtDate());
                $mpProductModel->save();
            }
        } catch (\Exception $e) {
            $this->mpHelper->logDataInLogger(
                "Observer_CatalogProductSaveAfterObserver execute : ".$e->getMessage()
            );
            $this->messageManager->addError($e->getMessage());
        }
    }
}
