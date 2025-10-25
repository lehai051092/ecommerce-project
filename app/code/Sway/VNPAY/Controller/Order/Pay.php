<?php
declare(strict_types=1);

namespace Sway\VNPAY\Controller\Order;

/**
 * Class Sway\VNPAY\Controller\Order\Pay
 */
class Pay extends \Sway\VNPAY\Controller\Order
{
    /**
     * Order success action
     *
     * @return \Magento\Framework\Controller\ResultInterface
     */
    public function execute()
    {
        try {
            $this->logger->info(__METHOD__);
            $this->logger->info('Response Data From VNPAY');
            $this->logger->info(sprintf('Data: %s', json_encode($this->request->getParams())));
            $vnp_SecureHash = $this->request->getParam('vnp_SecureHash', '');
            $SECURE_SECRET = $this->config->getSecretKey();
            $responseParams = $this->request->getParams();
            $vnp_ResponseCode = $this->request->getParam('vnp_ResponseCode', '');
            $inputData = [];
            foreach ($responseParams as $key => $value) {
                $inputData[$key] = $value;
            }
            unset($inputData['vnp_SecureHashType']);
            unset($inputData['vnp_SecureHash']);
            ksort($inputData);
            $i = 0;
            $hashData = '';
            foreach ($inputData as $key => $value) {
                if ($i == 1) {
                    $hashData = $hashData . '&' . urlencode($key) . "=" . urlencode((string)$value);
                } else {
                    $hashData = $hashData . urlencode($key) . "=" . urlencode((string)$value);
                    $i = 1;
                }
            }

            $secureHash = hash_hmac('sha512', $hashData, $SECURE_SECRET);
            $this->logger->info(sprintf('vnp_SecureHash: %s', $vnp_SecureHash));
            $this->logger->info(sprintf('secureHash: %s', $secureHash));
            $this->logger->info(sprintf('vnp_ResponseCode: %s', $vnp_ResponseCode));
            if ($secureHash == $vnp_SecureHash && $vnp_ResponseCode == '00') {
                $this->checkout->processInvoiceOrder($this->request);
                $this->messageManager->addSuccessMessage(__('Thanh toán thành công qua VNPAY'));
                return $this->redirectFactory->create()->setPath('checkout/onepage/success');
            } else {
                $this->checkout->processFailureOrder($this->request);
                $this->messageManager->addErrorMessage(__('Thanh toán qua VNPAY thất bại.'));
                $this->messageManager->addComplexErrorMessage(
                    'vnpayPaymentFailure',
                    ['order_history_link' => $this->urlInterface->getUrl('sales/order/history')]
                );
                return $this->redirectFactory->create()->setPath('checkout/onepage/failure');
            }
        } catch (\LogicException $exception) {
            $this->messageManager->addErrorMessage(__($exception->getMessage()));
            $this->logger->critical($exception);
        } catch (\Exception $e) {
            $this->messageManager->addErrorMessage(__('Something went wrong while processing order. Please contact us so we can assist you.'));
            $this->logger->critical($e);
        }

        return $this->redirectFactory->create()->setPath('checkout/onepage/failure');
    }
}
