<?php
declare(strict_types=1);

namespace Sway\PrepaymentDeposit\Model\Api;

use Exception;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Quote\Api\CartRepositoryInterface;
use Sway\Api\Helper\Data as ApiHelper;
use Sway\PrepaymentDeposit\Api\DepositInterface;

class Deposit implements DepositInterface
{
    /**
     * @var ApiHelper
     */
    private $apiHelper;

    /**
     * @var CartRepositoryInterface
     */
    private $quoteRepository;

    /**
     * @param ApiHelper $apiHelper
     * @param CartRepositoryInterface $quoteRepository
     */
    public function __construct(
        ApiHelper $apiHelper,
        CartRepositoryInterface $quoteRepository
    ) {
        $this->apiHelper = $apiHelper;
        $this->quoteRepository = $quoteRepository;
    }

    /**
     * @param $customerId
     * @return int
     */
    public function update($customerId)
    {
        try {
            $params = $this->apiHelper->getRequest()->getBodyParams();
            $isUsePrepaymentDeposit = $params['is_use_prepayment_deposit'] ?? null;
            if (null === $isUsePrepaymentDeposit) {
                return $this->apiHelper->responseBadRequestError(__('Thiếu thông tin is_use_prepayment_deposit.'));
            }

            $quote = $this->quoteRepository->getActiveForCustomer($customerId);
            if (!$quote || $quote->getIsVirtual() || 0 == $quote->getItemsCount()) {
                return $this->apiHelper->responseBadRequestError(__('Không tìm thấy giỏ hàng'));
            }

            if ((bool)$quote->getUsePrepaymentDeposit() != $isUsePrepaymentDeposit) {
                $quote->setUsePrepaymentDeposit($isUsePrepaymentDeposit);
                $this->quoteRepository->save($quote);
            }

            return $this->apiHelper->responseSuccess([], __('Cập nhật đặt cọc thành công'));
        } catch (NoSuchEntityException|Exception $e) {
            return $this->apiHelper->responseServerError($e->getMessage());
        }
    }
}
