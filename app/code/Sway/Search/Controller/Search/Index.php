<?php
declare(strict_types=1);

namespace Sway\Search\Controller\Search;

use Magento\Framework\App\Action\HttpGetActionInterface;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\App\Response\Http;
use Magento\Framework\Controller\Result\JsonFactory;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Serialize\Serializer\Json;
use Magento\Framework\View\Result\PageFactory;
use Psr\Log\LoggerInterface;
use Magento\Customer\Model\SessionFactory;
use Magento\Search\Model\ResourceModel\Query\CollectionFactory as QueryCollectionFactory;

class Index implements HttpGetActionInterface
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
     * @var \Magento\Framework\App\Request\Http
     */
    protected $request;

    /**
     * @var JsonFactory
     */
    protected $resultJsonFactory;

    /**
     * @var SessionFactory
     */
    protected SessionFactory $customerSession;
    /**
     * @var QueryCollectionFactory
     */
    protected QueryCollectionFactory $queryFactory;

    /**
     * Contractor
     *
     * @param JsonFactory $resultJsonFactory
     * @param RequestInterface $request
     * @param PageFactory $resultPageFactory
     * @param Json $json
     * @param LoggerInterface $logger
     * @param Http $http
     * @param SessionFactory $customerSession
     * @param QueryCollectionFactory $queryFactory
     */
    public function __construct(
        JsonFactory $resultJsonFactory,
        \Magento\Framework\App\RequestInterface $request,
        PageFactory $resultPageFactory,
        Json $json,
        LoggerInterface $logger,
        Http $http,
        SessionFactory   $customerSession,
        QueryCollectionFactory     $queryFactory
    ) {
        $this->resultJsonFactory = $resultJsonFactory;
        $this->request = $request;
        $this->resultPageFactory = $resultPageFactory;
        $this->serializer = $json;
        $this->logger = $logger;
        $this->http = $http;
        $this->customerSession = $customerSession;
        $this->queryFactory = $queryFactory;
    }

    /**
     * Execute view action
     *
     * @return \Magento\Framework\Controller\Result\Json
     */
    public function execute()
    {
        $resultJson = $this->resultJsonFactory->create();
        $response = [
            'message' => __('Success')
        ];
        try {
            $response['data'] = $this->getAllQueryByCustomer();
            return $resultJson->setData($response);
        } catch (LocalizedException $e) {
            $response['message'] = $e->getMessage();
            $resultJson->setHttpResponseCode(400);
        } catch (\Exception $e) {
            $response['message'] = __('Something went wrong');
            $resultJson->setHttpResponseCode(500);
            $this->logger->critical($e);
        }
        return $resultJson->setData($response);
    }

    /**
     * Create json response
     *
     * @return Http|\Magento\Framework\App\Response\HttpInterface
     */
    public function jsonResponse($response = '')
    {
        $this->http->getHeaders()->clearHeaders();
        $this->http->setHeader('Content-Type', 'application/json');
        return $this->http->setBody(
            $this->serializer->serialize($response)
        );
    }
    /**
     * @return mixed
     */
    public function getCustomer()
    {
        return $this->customerSession->create()->getCustomer();
    }

    public function getAllQueryByCustomer()
    {
        $customerId = $this->getCustomer()->getId();
        if ($this->getCustomer()->getId()) {
            $query = $this->queryFactory->create();
            $query->addFieldToFilter("customer_id",$customerId);
            $query->getSelect()->order('query_id DESC')->limit(5);
            return $query->getData();
        }
        return [];
    }
}
