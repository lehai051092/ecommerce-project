<?php

namespace Sway\Api\Model\Api;

use Magento\Framework\Webapi\Rest\Response;
use Magento\Framework\Webapi\Rest\Request;
use Sway\Api\Helper\Data;
use Magento\Framework\Webapi\Response as ResponseConstraint;

class Config
{
    protected $request;

    protected $response;

    protected $helperData;

    public function __construct(
        Request $request,
        Response $response,
        Data $helperData
    ) {
        $this->request = $request;
        $this->response = $response;
        $this->helperData = $helperData;
    }

    /**
     * {@inheritdoc}
     */
    public function getHomepageConfig()
    {
        return $this->response->setHeader('Content-Type', 'application/json', true)
            ->setBody(json_encode([
                'status' => ResponseConstraint::HTTP_OK,
                'data' => [
                    'is_show_banner' => $this->helperData->getGeneralConfig('is_show_banner'),
                    'is_show_hot_product' => $this->helperData->getGeneralConfig('is_show_hot_product'),
                    'is_show_best_seller_product' => $this->helperData->getGeneralConfig('is_show_best_seller_product')
                ]
            ]))
            ->sendResponse();
    }
}
