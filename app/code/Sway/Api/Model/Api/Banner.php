<?php

namespace Sway\Api\Model\Api;

use Magento\Framework\App\ResourceConnection;
use Magento\Framework\Webapi\Exception;
use Magento\Framework\Webapi\Rest\Response;
use Magento\Store\Model\StoreManagerInterface;
use Magento\Framework\Webapi\Response as ResponseConstraint;
use Sway\Api\Helper\Data;

class Banner
{
    protected $storeManager;

    protected $resourceConnection;

    protected $response;

    protected $helperData;

    public function __construct(
        StoreManagerInterface $storeManager,
        ResourceConnection $resourceConnection,
        Response $response,
        Data $helperData
    )
    {
        $this->storeManager = $storeManager;
        $this->resourceConnection = $resourceConnection;
        $this->response = $response;
        $this->helperData = $helperData;
    }

    /**
     * @inheritdoc
     */
    public function getData()
    {
        $bannerKeyWord = "pagebuilder-slide-wrapper";
        $connection = $this->resourceConnection->getConnection();
        $select = $connection->select()->from('cms_block')->where("content LIKE '%".$bannerKeyWord."%'");
        $cmsBanner = $connection->fetchRow($select);
        $data = [
            'status' => Exception::HTTP_NOT_FOUND,
            'message' => 'No data invalid',
        ];

        if ($cmsBanner && $this->helperData->getGeneralConfig('is_show_banner')) {
            $mediaUrl = $this->storeManager->getStore()->getBaseUrl(\Magento\Framework\UrlInterface::URL_TYPE_MEDIA);
            $checkString = explode('media url=', $cmsBanner['content']);
            if (count($checkString) > 1) {
                unset($checkString[0]);
                foreach ($checkString as $value) {
                    $path = explode("}", $value);
                    $slider[] = $mediaUrl . $path[0];
                }

                $data = [
                    'status' => ResponseConstraint::HTTP_OK,
                    'data' => $slider
                ];
            }

        }

        return $this->response->setHeader('Content-Type', 'application/json', true)
            ->setBody(json_encode($data))
            ->sendResponse();
    }
}
