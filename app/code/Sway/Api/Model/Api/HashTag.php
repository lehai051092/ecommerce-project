<?php

namespace Sway\Api\Model\Api;

use Magento\Framework\Webapi\Exception;
use Magento\Framework\Webapi\Response as ResponseConstraint;
use Magento\Framework\Webapi\Rest\Request;
use Magento\Framework\Webapi\Rest\Response;
use Magento\Catalog\Model\ResourceModel\Product\CollectionFactory as ProductFactory;
use Sway\HashTag\Model\ResourceModel\HashTag\CollectionFactory as HashTagCollectionFactory;

class HashTag implements \Sway\Api\HashTag\HashTagInterface
{
    /**
     * @var Response
     */
    protected $response;
    /**
     * @var ProductFactory
     */
    protected $productFactory;
    /**
     * @var Request
     */
    private Request $request;
    /**
     * @var HashTagCollectionFactory
     */
    private HashTagCollectionFactory $hashTagCollectionFactory;

    /**
     * @param Response $response
     * @param ProductFactory $productFactory
     * @param Request $request
     * @param HashTagCollectionFactory $hashTagCollectionFactory
     */
    public function __construct(
        Response $response,
        ProductFactory $productFactory,
        Request $request,
        HashTagCollectionFactory $hashTagCollectionFactory
    ) {
        $this->response = $response;
        $this->productFactory = $productFactory;
        $this->request = $request;
        $this->hashTagCollectionFactory = $hashTagCollectionFactory;
    }

    /**
     * GET api hashtag
     * @return int
     */
    public function getAll()
    {
        $data = [
            'status' => Exception::HTTP_NOT_FOUND,
            'message' => 'No data invalid',
        ];
        $result = $this->hashTagCollectionFactory->create()
            ->addFieldToSelect(['id',"code","name"])
            ->load();

        if(count($result)) {
            $data = [
                'status' => ResponseConstraint::HTTP_OK,
                'data' => $result->getData()
            ];
        }

        return $this->response->setHeader('Content-Type', 'application/json', true)
            ->setBody(json_encode($data))
            ->sendResponse();
    }

    /**
     * @param $id
     * @return int|Response\Renderer\Json|null
     */
    public function getProductById($id)
    {
        $data = [
            'status' => Exception::HTTP_NOT_FOUND,
            'message' => 'No data invalid',
        ];

        $page = ($this->request->getParam('page')) ? $this->request->getParam('page') : 1;
        $pageSize = ($this->request->getParam('limit')) ? $this->request->getParam('limit') : 10;

        $results = $this->productFactory->create()
            ->addAttributeToSelect('*')
            ->addAttributeToFilter('sway_hashtag', ['eq' => $id])
            ->setPageSize($pageSize)
            ->setCurPage($page)
            ->load();
        if (count($results)) {
            $data = [
                'status' => ResponseConstraint::HTTP_OK,
                'data' => $results->toArray()
            ];
        }

        return $this->response->setHeader('Content-Type', 'application/json', true)
            ->setBody(json_encode($data))
            ->sendResponse();
    }
}
