<?php
/**
 * Copyright ©  All rights reserved.
 * See COPYING.txt for license details.
 */
declare(strict_types=1);

namespace Sway\AdminActionLog\Helper;

use Magento\Backend\Model\Auth\Session;
use Magento\Catalog\Model\ResourceModel\Product\CollectionFactory as ProductCollectionFactory;
use Magento\Framework\App\Helper\AbstractHelper;
use Magento\Framework\App\Helper\Context;
use Magento\Framework\App\Request\Http;
use Magento\Framework\DataObject;
use Magento\Framework\Exception\LocalizedException;
use Sway\AdminActionLog\Api\Data\LogInterface;
use Sway\AdminActionLog\Api\LogRepositoryInterface;
use Sway\AdminActionLog\Model\LogFactory;
use Sway\Marketplace\Helper\Data as MkHelper;
use Webkul\Marketplace\Model\ResourceModel\Orders\CollectionFactory as WebkulOrdersCollectionFactory;

class Data extends AbstractHelper
{
    /**
     * @var Session
     */
    protected $authSession;

    /**
     * @var Http
     */
    protected $request;

    /**
     * @var LogFactory
     */
    protected $logFactory;

    /**
     * @var LogRepositoryInterface
     */
    protected $logRepository;

    /**
     * @var MkHelper
     */
    protected $mkHelper;

    /**
     * @var ProductCollectionFactory
     */
    protected $productCollectionFactory;

    /**
     * @var WebkulOrdersCollectionFactory
     */
    protected $webkulOrdersCollectionFactory;

    /**
     * @param Context $context
     * @param Session $authSession
     * @param Http $request
     * @param LogFactory $logFactory
     * @param LogRepositoryInterface $logRepository
     * @param MkHelper $mkHelper
     * @param ProductCollectionFactory $productCollectionFactory
     * @param WebkulOrdersCollectionFactory $webkulOrdersCollectionFactory
     */
    public function __construct(
        Context $context,
        Session $authSession,
        Http $request,
        LogFactory $logFactory,
        LogRepositoryInterface $logRepository,
        MkHelper $mkHelper,
        ProductCollectionFactory $productCollectionFactory,
        WebkulOrdersCollectionFactory $webkulOrdersCollectionFactory
    ) {
        parent::__construct($context);
        $this->authSession = $authSession;
        $this->request = $request;
        $this->logFactory = $logFactory;
        $this->logRepository = $logRepository;
        $this->mkHelper = $mkHelper;
        $this->productCollectionFactory = $productCollectionFactory;
        $this->webkulOrdersCollectionFactory = $webkulOrdersCollectionFactory;
    }

    /**
     * @return MkHelper
     */
    public function getMarketplaceHelper()
    {
        return $this->mkHelper;
    }

    /**
     * @param $orderId
     * @return DataObject
     */
    public function getSellerByOrderId($orderId)
    {
        $collection = $this->webkulOrdersCollectionFactory->create()
            ->addFieldToSelect('*')
            ->addFieldToFilter('order_id', $orderId);

        return $collection->getLastItem();
    }

    /**
     * @param $productId
     * @return DataObject
     */
    public function getProductById($productId)
    {
        return $this->productCollectionFactory->create()
            ->addFieldToSelect('*')
            ->addFieldToFilter('entity_id', $productId)
            ->getFirstItem();
    }

    /**
     * @return mixed|string|null
     */
    public function getCurrentUsername()
    {
        return $this->authSession->getUser()->getUserName();
    }

    /**
     * @return string
     */
    public function getActionName()
    {
        return $this->request->getFullActionName();
    }

    /**
     * @param string $detail
     * @return void
     * @throws LocalizedException
     */
    public function createNewLog(string $detail = '')
    {
        /** @var $log LogInterface */
        $log = $this->logFactory->create();
        $log->setName($this->getCurrentUsername());
        $log->setAction($this->getActionName());
        $log->setDetail($detail);

        $this->logRepository->save($log);
    }
}
