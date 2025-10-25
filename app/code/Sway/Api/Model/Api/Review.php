<?php


namespace Sway\Api\Model\Api;

use Magento\Framework\App\ResourceConnection;
use Magento\Framework\Webapi\Exception;
use Magento\Framework\Webapi\Response as ResponseConstraint;
use Magento\Framework\Webapi\Rest\Request;
use Magento\Framework\Webapi\Rest\Response;
use Magento\Review\Model\Review as Model;

class Review
{
    protected $resourceConnection;

    protected $response;

    protected $request;

    protected $review;

    public function __construct(
        ResourceConnection $resourceConnection,
        Response $response,
        Request $request,
        Model $review
    )
    {
        $this->resourceConnection = $resourceConnection;
        $this->response = $response;
        $this->request = $request;
        $this->review = $review;
    }

    /**
     * @inheritdoc
     */
    public function save()
    {
        $params = $this->request->getParams();
        $data = [
            'status' => Exception::HTTP_NOT_FOUND,
            'message' => 'No data invalid',
        ];

        try{
            $review = $this->review->setEntityPkValue($params['product_id'])
                ->setEntityId(1)
                ->setStatusId(\Magento\Review\Model\Review::STATUS_PENDING)
                ->setTitle($params['title'])
                ->setDetail($params['detail'])
//                ->setStoreId($params['store_id'])
//                ->setStores(1)
                ->setCustomerId(null)
                ->setNickname($params['nickname'])
                ->save();

            $data = [
                'status' => ResponseConstraint::HTTP_OK,
                'data' => $review->toArray()
            ];
        }catch (\Exception $e){
            $data['message'] = $e->getMessage();
        }

        return $this->response->setHeader('Content-Type', 'application/json', true)
            ->setBody(json_encode($data))
            ->sendResponse();
    }
}
