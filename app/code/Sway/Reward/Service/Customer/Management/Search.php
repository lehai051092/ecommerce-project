<?php

namespace Sway\Reward\Service\Customer\Management;

use Mirasvit\Rewards\Api\Repository\TransactionRepositoryInterface;
use Mirasvit\Rewards\Api\Repository\ReferralRepositoryInterface;
use Magento\Catalog\Helper\Image;
use Magento\Framework\Api\SearchCriteriaBuilder;
use Magento\Sales\Api\OrderRepositoryInterface;

class Search extends \Mirasvit\RewardsApi\Service\Customer\Management\Search
{
    protected $transactionRepository;

    protected $searchCriteriaBuilder;

    protected $orderRepository;

    protected $imageHelper;

    public function __construct(
        TransactionRepositoryInterface $transactionRepository,
        ReferralRepositoryInterface $referralRepository,
        SearchCriteriaBuilder $searchCriteriaBuilder,
        OrderRepositoryInterface $orderRepository,
        Image $imageHelper

    ) {
        $this->transactionRepository = $transactionRepository;
        $this->searchCriteriaBuilder = $searchCriteriaBuilder;
        $this->orderRepository = $orderRepository;
        $this->imageHelper = $imageHelper;

        parent::__construct($transactionRepository, $referralRepository, $searchCriteriaBuilder);
    }

    /**
     * {@inheritdoc}
     */
    public function getTransactions($customerId, \Magento\Framework\Api\SearchCriteriaInterface $searchCriteria = null)
    {
        if ($searchCriteria) {
            $customerSearchCriteria = $this->searchCriteriaBuilder
                ->addFilter('customer_id', $customerId)->create();
            $groups                 = $searchCriteria->getFilterGroups();
            foreach ($customerSearchCriteria->getFilterGroups() as $filterGroup) {
                $groups[] = $filterGroup;
            }
            $searchCriteria->setFilterGroups($groups);
        } else {
            $searchCriteria = $this->searchCriteriaBuilder
                ->addFilter('customer_id', $customerId)->create();
        }

        $transactions = $this->transactionRepository->getList($searchCriteria)->getItems();
        $result = [];
        foreach ($transactions as $transaction) {
            $itemTransaction = $transaction->toArray();
            $code = $transaction['code'] ?? null;
            if (!$code) {
                continue;
            }

            $codesFormat = explode('-', $code);
            $orderId = end($codesFormat);
            $order = $this->orderRepository->get($orderId);

            foreach ($order->getAllItems() as $item) {// One order have one item by sway logic
                $imageUrl = $this->imageHelper->init($item->getProduct(), 'small_image',['type'=>'small_image'])->keepAspectRatio(true)->resize('75', '75')->getUrl();
                $itemTransaction['item'] = [
                    'image' => $imageUrl,
                    'name' => $item->getProduct()->getName(),
                ];
            }
            
            $result[] = $itemTransaction;
        }

        return $result;
    }
}
