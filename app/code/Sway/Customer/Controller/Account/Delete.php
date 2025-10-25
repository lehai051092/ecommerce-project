<?php

declare(strict_types=1);

namespace Sway\Customer\Controller\Account;

use Magento\Customer\Api\CustomerRepositoryInterface;
use Magento\Customer\Model\CustomerRegistry;
use Magento\Customer\Model\Session as CustomerSession;
use Magento\Framework\App\Action\Action;
use Magento\Framework\App\Action\Context;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\Data\Form\FormKey\Validator;
use Magento\Framework\Controller\ResultFactory;
use Magento\Framework\Encryption\Encryptor;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Registry;
use Magento\Sales\Model\ResourceModel\Order\Collection as OrderCollection;

class Delete extends Action
{
    protected $customerSession;

    protected $resultFactory;

    protected $formKeyValidator;

    protected $customerRepository;

    protected $registry;

    protected $customerRegistry;

    protected $encryptor;

    protected $request;

    protected $orderCollection;

    public function __construct(
        CustomerSession $customerSession,
        ResultFactory $resultFactory,
        Context $context,
        Validator $formKeyValidator,
        CustomerRepositoryInterface $customerRepository,
        Registry $registry,
        CustomerRegistry $customerRegistry,
        Encryptor $encryptor,
        RequestInterface $request,
        OrderCollection $orderCollection
    ) {
        $this->customerSession = $customerSession;
        $this->resultFactory = $resultFactory;
        $this->formKeyValidator = $formKeyValidator;
        $this->customerRepository = $customerRepository;
        $this->registry = $registry;
        $this->customerRegistry = $customerRegistry;
        $this->encryptor = $encryptor;
        $this->request = $request;
        $this->orderCollection = $orderCollection;

        parent::__construct($context);
    }

    public function execute()
    {
        $this->registry->register('isSecureArea', true);
        if (!$this->customerSession->isLoggedIn()) {
            throw new LocalizedException(__('Request Invalid'));
        }

        $resultRedirect = $this->resultRedirectFactory->create();
        $formKeyIsValid = $this->formKeyValidator->validate($this->getRequest());
        $isPost = $this->getRequest()->isPost();
        if (!$formKeyIsValid || !$isPost) {
            $this->messageManager->addErrorMessage(__('Account cannot be deleted.'));

            return $resultRedirect->setPath($this->_redirect->getRefererUrl());
        }

        $customerId = $this->customerSession->getCustomer()->getId();
        if (!empty($customerId)) {
            // Check password
            $password = $this->request->getPost('password') ?? null;

            $customerSecure = $this->customerRegistry->retrieveSecureData($customerId);
            $hash = $customerSecure->getPasswordHash();
            if (!$this->encryptor->validateHash($password, $hash)) {
                $this->messageManager->addErrorMessage('Vui lòng điền chính xác mật khẩu để thực hiện xóa tài khoản.');

                return $resultRedirect->setPath($this->_redirect->getRefererUrl());
            }

            // Check user still have order not complete
            $orders = $this->orderCollection->addFieldToFilter('customer_id', $customerId);
            foreach($orders as $order) {
                $orderStatus = $order->getStatus();
                if ($orderStatus == 'pending' || $orderStatus == 'processing') {
                    $this->messageManager->addErrorMessage('Bạn đang có đơn hàng chưa hoàn thiện, không thể thực hiện xóa');

                    return $resultRedirect->setPath($this->_redirect->getRefererUrl());
                }
            }

            try {
                $this->customerRepository->deleteById($customerId);
                $this->messageManager->addSuccessMessage(__('Delete account success.'));
            } catch (\Exception $exception) {
                $this->messageManager->addErrorMessage($exception->getMessage());
            }
        }

        /** @var \Magento\Backend\Model\View\Result\Redirect $resultRedirect */
        $resultRedirect = $this->resultFactory->create(ResultFactory::TYPE_REDIRECT);

        return $resultRedirect->setPath('customer/account/login');
    }
}
