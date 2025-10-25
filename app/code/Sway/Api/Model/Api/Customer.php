<?php


namespace Sway\Api\Model\Api;


use Magento\Customer\Model\CustomerFactory;
use Magento\Framework\App\ResourceConnection;
use Magento\Framework\Webapi\Exception;
use Magento\Framework\Webapi\Response as ResponseConstraint;
use Magento\Framework\Webapi\Rest\Response;
use Magento\Store\Model\StoreManagerInterface;
use Magento\Framework\Registry;
use Magento\Sales\Model\OrderFactory;
use Magento\Sales\Model\ResourceModel\Order\Collection as OrderCollection;


class Customer
{
    protected $storeManager;

    protected $resourceConnection;

    protected $response;

    protected $registry;

    protected $customerFactory;

    protected $orderFactory;

    protected $orderCollection;

    public function __construct(
        StoreManagerInterface $storeManager,
        ResourceConnection $resourceConnection,
        Response $response,
        Registry $registry,
        CustomerFactory $customerFactory,
        OrderFactory $orderFactory,
        OrderCollection $orderCollection
    ) {
        $this->storeManager = $storeManager;
        $this->resourceConnection = $resourceConnection;
        $this->response = $response;
        $this->registry = $registry;
        $this->customerFactory = $customerFactory;
        $this->orderFactory = $orderFactory;
        $this->orderCollection = $orderCollection;
    }

    /**
     * @inheritdoc
     */
    public function deleteCustomer($customerId)
    {
        $this->registry->register('isSecureArea', true);
        $customer = $this->customerFactory->create()->load($customerId);
        if ($customer) {
            $orders = $this->orderCollection->addFieldToFilter('customer_id', $customerId);
            foreach($orders as $order) {
                $orderStatus = $order->getStatus();
                if ($orderStatus == 'pending' || $orderStatus == 'processing') {
                    $data = [
                        'status' => Exception::HTTP_BAD_REQUEST,
                        'message' => __('Bạn đang có đơn hàng chưa hoàn thiện, không thể thực hiện xóa')
                    ];

                    return $this->response->setHeader('Content-Type', 'application/json', true)
                        ->setBody(json_encode($data))
                        ->sendResponse();
                }
            }
            $customer->delete();
            $data = [
                'status' => ResponseConstraint::HTTP_OK,
                'message' => "Customer delete success"
            ];
        } else {
            $data = [
                'status' => Exception::HTTP_NOT_FOUND,
                'message' => 'No data invalid',
            ];
        }

        return $this->response->setHeader('Content-Type', 'application/json', true)
            ->setBody(json_encode($data))
            ->sendResponse();
    }

    /**
     * @inheritdoc
     */
    public function getById($customerId)
    {
        $customer = $this->customerFactory->create()->load($customerId);
        if ($customer) {
            $addressArr = [];
            $addressObj = $customer->getAddresses();
            foreach ($addressObj as $address) {
                $addressArr[] = $address->toArray();
            }
            $customer = $customer->getData();
            $orders = $this->orderFactory->create()->getCollection()->addFieldToSelect(
                '*'
            )->addFieldToFilter(
                'customer_id',
                $customerId
            )->setOrder(
                'created_at',
                'desc'
            );

            $totalOrders = 0;
            $totalSpentMoney = 0;
            if ($orders->getData()) {
                foreach ($orders->getData() as $order) {
                    $totalOrders++;
                    $totalSpentMoney += $order['grand_total'];
                }
            }
            $customer['address'] = $addressArr;
            $customer['totalOrders'] = $totalOrders;
            $customer['totalSpentMoney'] = $totalSpentMoney;

            $data = [
                'status' => ResponseConstraint::HTTP_OK,
                'data' => $customer
            ];
        } else {
            $data = [
                'status' => Exception::HTTP_NOT_FOUND,
                'message' => 'No data invalid',
            ];
        }

        return $this->response->setHeader('Content-Type', 'application/json', true)
            ->setBody(json_encode($data))
            ->sendResponse();
    }
}
