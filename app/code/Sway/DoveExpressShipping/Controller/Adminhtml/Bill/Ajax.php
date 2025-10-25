<?php
/**
 * Copyright ©  All rights reserved.
 * See COPYING.txt for license details.
 */
declare(strict_types=1);

namespace Sway\DoveExpressShipping\Controller\Adminhtml\Bill;

use Magento\Framework\App\Action\Action;
use Magento\Framework\App\Action\Context;
use Magento\Framework\App\Action\HttpPostActionInterface;
use Magento\Framework\App\ResponseInterface;
use Magento\Framework\Controller\Result\Json;
use Magento\Framework\Controller\Result\JsonFactory;
use Magento\Framework\Controller\ResultInterface;
use Magento\Framework\DataObject;
use Magento\Framework\Exception\LocalizedException;
use Psr\Log\LoggerInterface;
use Sway\DoveExpressShipping\Model\ResourceModel\PickupLocation\Collection;
use Sway\DoveExpressShipping\Model\ResourceModel\PickupLocation\CollectionFactory;

class Ajax extends Action implements HttpPostActionInterface
{
    /**
     * @var JsonFactory
     */
    protected $jsonFactory;

    /**
     * @var LoggerInterface
     */
    protected $logger;

    /**
     * @var CollectionFactory
     */
    protected $collectionFactory;

    /**
     * Price constructor.
     * @param Context $context
     * @param JsonFactory $jsonFactory
     * @param LoggerInterface $logger
     * @param CollectionFactory $collectionFactory
     */
    public function __construct(
        Context $context,
        JsonFactory $jsonFactory,
        LoggerInterface $logger,
        CollectionFactory $collectionFactory
    ) {
        parent::__construct($context);
        $this->jsonFactory = $jsonFactory;
        $this->logger = $logger;
        $this->collectionFactory = $collectionFactory;
    }

    /**
     * @return ResponseInterface|Json|ResultInterface
     */
    public function execute()
    {
        $result = $this->jsonFactory->create();
        $response = ['message' => 'Xử Lý Dữ Liệu Ajax Done!'];

        $type = $this->getRequest()->getParam('type');

        if ($type) {
            if ($type === 'init') {
                $storePickupCode = $this->getRequest()->getParam('store_pickup_code');
                if (!$storePickupCode) {
                    return $result->setData($response['message'] = 'Xử Lý Dữ Liệu Ajax Fail!');
                }
                $currentStorePickupCode = $this->getStorePickupByCode($storePickupCode);

                if (!$currentStorePickupCode) {
                    return $result->setData($response['message'] = 'Xử Lý Dữ Liệu Ajax Fail!');
                }

                $storesCollection = $this->getStoresPickupByTTID($currentStorePickupCode->getData('tt_id'));
                if ($storesCollection->count() <= 0) {
                    return $result->setData($response['message'] = 'Xử Lý Dữ Liệu Ajax Fail!');
                }

                $stores = $this->getOptions($storesCollection);
                $response['province_code'] = $currentStorePickupCode->getData('tt_id');
            } else {
                $provinceCode = $this->getRequest()->getParam('province_code');
                if (!$provinceCode) {
                    return $result->setData($response['message'] = 'Xử Lý Dữ Liệu Ajax Fail!');
                }

                $storesCollection = $this->getStoresPickupByTTID($provinceCode);
                if ($storesCollection->count() <= 0) {
                    return $result->setData($response['message'] = 'Xử Lý Dữ Liệu Ajax Fail!');
                }

                $stores = $this->getOptions($storesCollection);
                $response['province_code'] = $provinceCode;
            }
            $response['stores'] = $stores;
        }

        try {
            return $result->setData($response);
        } catch (LocalizedException $e) {
            $response['message'] = $e->getMessage();
            $result->setHttpResponseCode(400);
        } catch (\Exception $e) {
            $response['message'] = __('Something went wrong');
            $result->setHttpResponseCode(500);
            $this->logger->critical($e->getMessage());
        }

        return $result->setData($response);
    }

    /**
     * @param $tt_id
     * @return Collection
     */
    private function getStoresPickupByTTID($tt_id)
    {
        return $this->collectionFactory->create()
            ->addFieldToSelect('*')
            ->addFieldToFilter('tt_id', $tt_id);
    }

    /**
     * @param $storePickupCode
     * @return DataObject
     */
    private function getStorePickupByCode($storePickupCode)
    {
        return $this->collectionFactory->create()
            ->addFieldToSelect('*')
            ->addFieldToFilter('code', $storePickupCode)
            ->getFirstItem();
    }

    /**
     * @param $items
     * @return array
     */
    private function getOptions($items): array
    {
        $options = [
            [
                'label' => 'None',
                'value' => '',
            ],
        ];

        foreach ($items as $item) {
            $options[] = [
                'label' => $item->getData('name'),
                'value' => $item->getData('code'),
            ];
        }

        return $options;
    }
}
