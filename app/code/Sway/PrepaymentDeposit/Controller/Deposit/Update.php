<?php
declare(strict_types=1);

namespace Sway\PrepaymentDeposit\Controller\Deposit;

use Magento\Checkout\Model\SessionFactory;
use Magento\Framework\App\ActionInterface;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\App\ResponseInterface;
use Magento\Framework\Controller\Result\Json;
use Magento\Framework\Controller\Result\JsonFactory;
use Magento\Framework\Controller\ResultInterface;
use Magento\Quote\Api\CartRepositoryInterface;

/**
 * Class Sway\PrepaymentDeposit\Controller\Deposit\Update
 */
class Update implements ActionInterface
{
    /**
     * @var JsonFactory
     */
    private $resultJsonFactory;

    /**
     * @var \Magento\Checkout\Model\SessionFactory
     */
    private $sessionFactory;

    /**
     * @var RequestInterface
     */
    private $request;
    /**
     * @var CartRepositoryInterface
     */
    private $cartRepository;

    /**
     * @param CartRepositoryInterface $cartRepository
     * @param RequestInterface $request
     * @param SessionFactory $sessionFactory
     * @param JsonFactory $resultJsonFactory
     */
    public function __construct(
        \Magento\Quote\Api\CartRepositoryInterface $cartRepository,
        \Magento\Framework\App\RequestInterface    $request,
        \Magento\Checkout\Model\SessionFactory     $sessionFactory,
        JsonFactory                                $resultJsonFactory
    )
    {
        $this->cartRepository = $cartRepository;
        $this->request = $request;
        $this->sessionFactory = $sessionFactory;
        $this->resultJsonFactory = $resultJsonFactory;
    }

    /**
     * @return ResponseInterface|Json|ResultInterface
     * @throws \Magento\Framework\Exception\LocalizedException
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     */
    public function execute()
    {
        $resultJson = $this->resultJsonFactory->create();
        /** @var \Magento\Quote\Model\Quote $quote */
        $quote = $this->sessionFactory->create()->getquote();
        $selected = (int)$this->request->getParam('is_selected');
        $response = [
            'success' => true
        ];
        if ($quote->getUsePrepaymentDeposit() != $selected) {
            $quote->setUsePrepaymentDeposit($selected);
            $this->cartRepository->save($quote);
            $response['message'] = "Update success";
        } else {
            $response['message'] = "No update";
        }

        return $resultJson->setData($response);
    }
}
