<?php
declare(strict_types=1);

namespace Sway\DoveExpressShipping\Ui\DataProvider\History\Listing;

use Magento\Framework\Api\FilterBuilder;
use Magento\Framework\Api\Search\ReportingInterface;
use Magento\Framework\Api\Search\SearchCriteriaBuilder;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\View\Element\UiComponent\DataProvider\DataProvider;
use Magento\Sales\Api\OrderRepositoryInterface;

class HistoryDataProvider extends DataProvider
{
    /**
     * @var OrderRepositoryInterface
     */
    private OrderRepositoryInterface $orderRepository;

    /**
     * HistoryDataProvider constructor.
     * @param string $name
     * @param string $primaryFieldName
     * @param string $requestFieldName
     * @param ReportingInterface $reporting
     * @param SearchCriteriaBuilder $searchCriteriaBuilder
     * @param RequestInterface $request
     * @param FilterBuilder $filterBuilder
     * @param OrderRepositoryInterface $orderRepository
     * @param array $meta
     * @param array $data
     */
    public function __construct(
        string $name,
        string $primaryFieldName,
        string $requestFieldName,
        ReportingInterface $reporting,
        SearchCriteriaBuilder $searchCriteriaBuilder,
        RequestInterface $request,
        FilterBuilder $filterBuilder,
        OrderRepositoryInterface $orderRepository,
        array $meta = [],
        array $data = []
    ) {
        parent::__construct(
            $name,
            $primaryFieldName,
            $requestFieldName,
            $reporting,
            $searchCriteriaBuilder,
            $request,
            $filterBuilder,
            $meta,
            $data
        );
        $this->orderRepository = $orderRepository;
    }

    /**
     * @inheritdoc
     */
    public function getData()
    {
        $loaderData = parent::getData();
        if (count($loaderData['items']) > 0) {
            foreach ($loaderData['items'] as $index => $item) {
                if (!empty($item['tracking_data'])) {
                    $trackingData = json_decode($item['tracking_data']);
                    $loaderData['items'][$index]['tracking'] = end($trackingData->tracking)->c_status;
                }

                if (!empty($item['order_id'])) {
                    $orderId = json_decode($item['order_id']);
                    $order = $this->orderRepository->get((int)$orderId);
                    $loaderData['items'][$index]['order_id'] = $order->getIncrementId();
                }

                $loaderData['items'][$index]['is_review_refund'] = ($item['is_reviewed_ship']) ? 'Có' : 'Không';
            }
        }

        return $loaderData;
    }
}
