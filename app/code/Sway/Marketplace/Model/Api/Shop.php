<?php
declare(strict_types=1);

namespace Sway\Marketplace\Model\Api;

use Exception;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Serialize\SerializerInterface;
use Magento\Framework\Stdlib\DateTime;
use Magento\Framework\Webapi\Rest\Response;
use Sway\Marketplace\Model\ResourceModel\SwaySellerFollower\CollectionFactory;
use Sway\Marketplace\Model\SwaySellerFollowerFactory;

/**
 * Class Sway\Marketplace\Model\Api\Shop
 */
class Shop implements \Sway\Marketplace\Api\ShopInterface
{
    /**
     * @var CollectionFactory
     */
    private $sellerFollowerCollectionFactory;

    /**
     * @var SwaySellerFollowerFactory
     */

    private $swaySellerFollowerFactory;

    /**
     * @var DateTime
     */
    private $dateTime;

    /**
     * @var Response
     */
    private $response;

    /**
     * @var SerializerInterface
     */
    private $serializer;

    /**
     * @param CollectionFactory $sellerFollowerCollectionFactory
     * @param SwaySellerFollowerFactory $swaySellerFollowerFactory
     * @param DateTime $dateTime
     * @param Response $response
     * @param SerializerInterface $serializer
     */
    public function __construct(
        CollectionFactory         $sellerFollowerCollectionFactory,
        SwaySellerFollowerFactory $swaySellerFollowerFactory,
        DateTime                  $dateTime,
        Response                  $response,
        SerializerInterface       $serializer
    ) {
        $this->sellerFollowerCollectionFactory = $sellerFollowerCollectionFactory;
        $this->swaySellerFollowerFactory = $swaySellerFollowerFactory;
        $this->dateTime = $dateTime;
        $this->response = $response;
        $this->serializer = $serializer;
    }

    /**
     * @param  int|string $shopId
     * @param  int|string $customerId
     * @return Response
     */
    public function follow($shopId, $customerId)
    {
        try {
            $sellerFollower = $this->swaySellerFollowerFactory->create();
            $sellerFollower->addData([
                'seller_id' => $shopId,
                'customer_id' => $customerId,
                'created_at' => $this->dateTime->formatDate(true),
                'updated_at' => $this->dateTime->formatDate(true),
            ]);

            $sellerFollower->save();
            $response = [
                'success' => true,
                'message' => __("Follow Success")
            ];
        } catch (LocalizedException $e) {
            $response = [
                'success' => false,
                'message' => $e->getMessage()
            ];
            $this->response->setStatusCode(400);
        } catch (Exception $e) {
            $response = [
                'success' => false,
                'message' => __('Something went wrong')
            ];
            $this->response->setStatusCode(400);
        }

        return $this->response->setContent($this->serializer->serialize($response))->send();
    }

    /**
     * @param  int|string $shopId
     * @param  int|string $customerId
     * @return Response
     */
    public function unFollow($shopId, $customerId)
    {
        try {
            $sellerFollower = $this->sellerFollowerCollectionFactory->create();
            $sellerFollower->addFieldToFilter('customer_id', $customerId)
                ->addFieldToFilter('seller_id', $shopId);
            $sellerFollower->walk('delete');
            $response = [
                'success' => true,
                'message' => __("Unfollow Success")
            ];
        } catch (LocalizedException $e) {
            $response = [
                'success' => false,
                'message' => $e->getMessage()
            ];
            $this->response->setStatusCode(400);
        } catch (Exception $e) {
            $response = [
                'success' => false,
                'message' => __('Something went wrong')
            ];
            $this->response->setStatusCode(400);
        }
        return $this->response->setContent($this->serializer->serialize($response))->send();
    }
}
