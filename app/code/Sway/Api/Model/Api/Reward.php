<?php
declare(strict_types=1);

namespace Sway\Api\Model\Api;

use Exception;
use Mirasvit\Rewards\Model\ResourceModel\Transaction\CollectionFactory as RewardsTransactionCollectionFactory;
use Sway\Api\Helper\Data as ApiHelper;
use Sway\Api\Reward\RewardsInterface;
use Mirasvit\Rewards\Api\RewardsInterface as MirasvitRewardsInterface;

class Reward implements RewardsInterface
{
    /**
     * @var ApiHelper
     */
    private $apiHelper;

    /**
     * @var MirasvitRewardsInterface
     */
    private $mirasvitRewards;

    /**
     * @var RewardsTransactionCollectionFactory
     */
    private $rewardsTransactionCollectionFactory;

    /**
     * @param ApiHelper $apiHelper
     * @param MirasvitRewardsInterface $mirasvitRewards
     * @param RewardsTransactionCollectionFactory $rewardsTransactionCollectionFactory
     */
    public function __construct(
        ApiHelper $apiHelper,
        MirasvitRewardsInterface $mirasvitRewards,
        RewardsTransactionCollectionFactory $rewardsTransactionCollectionFactory
    ) {
        $this->apiHelper = $apiHelper;
        $this->mirasvitRewards = $mirasvitRewards;
        $this->rewardsTransactionCollectionFactory = $rewardsTransactionCollectionFactory;
    }

    /**
     * @param $customerId
     * @return int|null
     */
    public function apply($customerId)
    {
        try {
            $params = $this->apiHelper->getRequest()->getBodyParams();
            $quote_id = $params['quote_id'] ?? null;
            $points_amount = $params['points_amount'] ?? null;
            if (!$quote_id) {
                return $this->apiHelper->responseBadRequestError(__('Trường quote_id không tồn tại.'));
            }

            if (!$points_amount) {
                return $this->apiHelper->responseBadRequestError(__('Trường points_amount không tồn tại.'));
            }

            $pointsBalance = $this->mirasvitRewards->getBalance($customerId);
            if ($pointsBalance < (int)$points_amount) {
                return $this->apiHelper->responseBadRequestError(__('Số điểm của bạn không đủ, vui lòng nhập lại.'));
            }

            $this->mirasvitRewards->apply($quote_id, $points_amount);

            return $this->apiHelper->responseSuccess([], __('Áp dụng point vào giỏ hàng thành công.'));
        } catch (Exception $e) {
            return $this->apiHelper->responseServerError($e->getMessage());
        }
    }

    /**
     * @param $customerId
     * @return int|null
     */
    public function getTransactions($customerId)
    {
        try {
            $transactions = $this->rewardsTransactionCollectionFactory->create()
                ->addFieldToSelect('*')
                ->addCustomerFilter($customerId)
                ->getData();

            return $this->apiHelper->responseSuccess(
                [
                    'transactions' => $transactions
                ],
                __('Lấy thông tin point đã sử dụng của customer thành công .')
            );
        } catch (\Exception $e) {
            return $this->apiHelper->responseServerError($e->getMessage());
        }
    }
}
