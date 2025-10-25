<?php
declare(strict_types=1);

namespace Sway\Api\Helper;

use Magento\Framework\App\Helper\AbstractHelper;
use Magento\Framework\App\Helper\Context;
use Magento\Framework\Webapi\Rest\Request;
use Magento\Framework\Webapi\Rest\Response;
use Magento\Store\Model\ScopeInterface;

class Data extends AbstractHelper
{
    const XML_PATH_HELLOWORLD = 'sway_homepage/';

    /**
     * @var Response
     */
    protected $response;

    /**
     * @var Request
     */
    protected $request;

    /**
     * @param Context $context
     * @param Response $response
     * @param Request $request
     */
    public function __construct(
        Context $context,
        Response $response,
        Request $request
    ) {
        parent::__construct($context);
        $this->response = $response;
        $this->request = $request;
    }

    public function getConfigValue($field, $storeId = null)
    {
        return $this->scopeConfig->getValue(
            $field, ScopeInterface::SCOPE_STORE, $storeId
        );
    }

    public function getGeneralConfig($code, $storeId = null)
    {
        return $this->getConfigValue(self::XML_PATH_HELLOWORLD . 'homepage/' . $code, $storeId);
    }

    /**
     * @param $data
     * @param int $statusCode
     * @return int|null
     */
    public function responseApi($data, int $statusCode)
    {
        return $this->response->setHeader('Content-Type', 'application/json', true)
            ->setStatusCode($statusCode)
            ->setBody(json_encode($data))
            ->sendResponse();
    }

    /**
     * @param $data
     * @param $message
     * @param int $statusCode
     * @return int|null
     */
    public function responseSuccess($data, $message, int $statusCode = 200)
    {
        $result = [
            'success' => true,
            'data' => $data,
            'message' => $message
        ];

        return $this->responseApi($result, $statusCode);
    }

    /**
     * @param $message
     * @param $statusCode
     * @return int|null
     */
    public function responseBadRequestError($message, $statusCode = 400)
    {
        $result = [
            'success' => false,
            'errorMessage' => $message
        ];

        return $this->responseApi($result, $statusCode);
    }

    /**
     * @param $message
     * @param $statusCode
     * @return int|null
     */
    public function responseServerError($message, $statusCode = 500)
    {
        $result = [
            'success' => false,
            'errorMessage' => $message
        ];

        return $this->responseApi($result, $statusCode);
    }

    /**
     * @return Request
     */
    public function getRequest()
    {
        return $this->request;
    }

    /**
     * @param array $options
     * @param int $itemId
     *
     * @return array
     */
    public function prepareOptions($options, $itemId)
    {
        if (isset($options['qty'])) {
            $options['qty'] = (float)$options['qty'];
            $options['reset_count'] = true;
        }

        if (!isset($options['options'])) {
            $options['options'] = [];
        }

        $options['id'] = $itemId;

        return $options;
    }
}
