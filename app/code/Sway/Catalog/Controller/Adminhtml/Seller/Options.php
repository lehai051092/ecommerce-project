<?php
declare(strict_types=1);

namespace Sway\Catalog\Controller\Adminhtml\Seller;

use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\App\Response\Http;
use Magento\Framework\App\Response\HttpInterface;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Serialize\Serializer\Json;
use Magento\Framework\View\Result\PageFactory;
use Psr\Log\LoggerInterface;
use Sway\Marketplace\Helper\Data;

class Options extends Action
{
    /**
     * @var PageFactory
     */
    protected $resultPageFactory;
    /**
     * @var Json
     */
    protected $serializer;
    /**
     * @var LoggerInterface
     */
    protected $logger;
    /**
     * @var Http
     */
    protected $http;

    /**
     * @var Data
     */
    protected $helper;

    /**
     * @param Context $context
     * @param PageFactory $resultPageFactory
     * @param Json $json
     * @param LoggerInterface $logger
     * @param Http $http
     * @param Data $helper
     */
    public function __construct(
        Context $context,
        PageFactory $resultPageFactory,
        Json $json,
        LoggerInterface $logger,
        Http $http,
        Data $helper
    ) {
        parent::__construct($context);
        $this->resultPageFactory = $resultPageFactory;
        $this->serializer = $json;
        $this->logger = $logger;
        $this->http = $http;
        $this->helper = $helper;
    }

    /**
     * @return Http|HttpInterface
     */
    public function execute()
    {
        try {
            $agencyId = $this->_request->getParam('agencyId');
            $sellerList = [];

            $sellerCollection = $this->helper->getSellerCollection();
            $customerEntity = $this->helper->getSellerCollection()->getTable('customer_entity');
            $sellerCollection->getSelect()->join(
                $customerEntity . ' as ce',
                'main_table.seller_id = ce.entity_id'
            )->where('main_table.store_id = 0 AND main_table.is_seller = 1 AND ce.agency_id = ' . $agencyId);

            foreach ($sellerCollection as $item) {
                $sellerList[] = ['value' => $item->getSellerId(), 'label' =>  $item->getFirstname() . ' ' . $item->getLastname()];
            }

            return $this->jsonResponse(['sellerList' => $sellerList]);
        } catch (LocalizedException $e) {
            return $this->jsonResponse($e->getMessage());
        } catch (\Exception $e) {
            $this->logger->critical($e);
            return $this->jsonResponse($e->getMessage());
        }
    }

    /**
     * Create json response
     *
     * @return Http|HttpInterface
     */
    public function jsonResponse($response)
    {
        $this->http->getHeaders()->clearHeaders();
        $this->http->setHeader('Content-Type', 'application/json');
        return $this->http->setBody(
            $this->serializer->serialize($response)
        );
    }
}
