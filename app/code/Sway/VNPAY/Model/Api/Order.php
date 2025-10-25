<?php
declare(strict_types=1);

namespace Sway\VNPAY\Model\Api;

use Magento\Framework\App\Response\HttpInterface;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Serialize\SerializerInterface;
use Magento\Framework\Webapi\Rest\Response;
use Magento\Sales\Model\ResourceModel\Order\CollectionFactory;
use Sway\VNPAY\Helper\Config;
use Sway\VNPAY\Model\Checkout;

/**
 * Class Sway\VNPAY\Model\Api\Order
 */
class Order implements \Sway\VNPAY\Api\OrderInterface
{
    /**
     * @var Config
     */
    private $config;

    /**
     * @var CollectionFactory
     */
    private $collectionFactory;

    /**
     * @var Checkout
     */
    private $checkout;

    /**
     * @var Response
     */
    private $response;

    /**
     * @var SerializerInterface
     */
    private $serializer;

    /**
     * @param SerializerInterface $serializer
     * @param CollectionFactory $collectionFactory
     * @param Config $config
     * @param Checkout $checkout
     * @param Response $response
     */
    public function __construct(
        SerializerInterface                     $serializer,
        CollectionFactory                       $collectionFactory,
        Config                                  $config,
        Checkout                                $checkout,
        Response $response
    ) {
        $this->serializer = $serializer;
        $this->collectionFactory = $collectionFactory;
        $this->config = $config;
        $this->checkout = $checkout;
        $this->response = $response;
    }

    /**
     * @return Response
     */
    public function getConfig()
    {
        try {
            $response = [
                'tm_code' => $this->config->getTmnCode(),
                'success' => true,
                'message' => 'SUCCESS'
            ];
        } catch (LocalizedException $exception) {
            $response = [
                'success' => false,
                'message' => $exception->getMessage()
            ];
            $this->response->setStatusCode(400);
        } catch (\Exception $e) {
            $response = [
                'success' => false,
                'message' => __('Something went wrong')
            ];
            $this->response->setStatusCode(500);
        }
        return $this->response->setContent($this->serializer->serialize($response))->send();
    }

    /**
     * @param string $orderIds
     * @param string|int $customerId
     * @return HttpInterface|Response
     */
    public function getPaymentLink(string $orderIds, $customerId)
    {
        try {
            $orderIds = array_values(explode(',', $orderIds));
            $orders = $this->collectionFactory->create()
                ->addFieldToFilter('entity_id', ['in' => [$orderIds]])
                ->addFieldToFilter('customer_id', $customerId);
            $notExists = array_diff($orderIds, $orders->getAllIds());
            if ($notExists) {
                throw new LocalizedException(
                    __("Order with id(s) %1 not exists", implode(',', $notExists))
                );
            }

            /** @var \Magento\Sales\Model\Order $order */
            foreach ($orders as $order) {
                if (!$order->canInvoice() || !in_array($order->getStatus(), ['pending', 'processing']) ||
                    !($order->getPayment() && $order->getPayment()->getMethod() == "vnpay")) {
                    throw new LocalizedException(
                        __("Can't create payment link for order %1", $order->getId())
                    );
                }
            }

            $paymentLink = $this->checkout->createPaymentUrlMultiOrder($orders);

            $response = [
                'payment_link' => $paymentLink,
                'success' => true,
                'message' => 'SUCCESS'
            ];
        } catch (LocalizedException $exception) {
            $response = [
                'payment_link' => '',
                'success' => false,
                'message' => $exception->getMessage()
            ];
            $this->response->setStatusCode(400);
        } catch (\Exception $e) {
            $response = [
                'payment_link' => '',
                'success' => false,
                'message' => __('Something went wrong')
            ];
            $this->response->setStatusCode(500);
        }

        return $this->response->setContent($this->serializer->serialize($response))->send();
    }
}
