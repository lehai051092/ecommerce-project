<?php
declare(strict_types=1);

namespace Sway\AdvancedPermissions\Helper;

use Magento\Backend\Model\UrlInterface;
use Magento\Framework\App\Helper\Context;
use Magento\Framework\App\ResponseInterface;
use Magento\Framework\AuthorizationInterface;
use Magento\Framework\Message\ManagerInterface;

/**
 * Class Sway\AdvancedPermissions\Helper\Data
 */
class Data extends \Magento\Framework\App\Helper\AbstractHelper
{
    const AGENCY_ID_FIELD_NAME = 'agency_id';
    const RESOURCE_ACCESS_ALL_ORDER = 'Sway_AdvancedPermissions::ManagerALlOrder';
    const RESOURCE_ACCESS_ALL_INVOICE = 'Sway_AdvancedPermissions::ManagerALlInvoice';
    const RESOURCE_ACCESS_ALL_CREDITMEMO = 'Sway_AdvancedPermissions::ManagerALlCreditMemo';
    const RESOURCE_ACCESS_ALL_SHIPMENT = 'Sway_AdvancedPermissions::ManagerALlShipment';
    const RESOURCE_ACCESS_ALL_TRANSACTION = 'Sway_AdvancedPermissions::ManagerALlTransactions';
    const RESOURCE_ACCESS_ALL_CUSTOMER = 'Sway_AdvancedPermissions::ManagerALlCustomer';
    const RESOURCE_ACCESS_ALL_PRODUCT = 'Sway_AdvancedPermissions::ManagerALlProduct';
    const RESOURCE_ACCESS_ALL_SELLER_PRODUCT = 'Sway_AdvancedPermissions::ManagerALlSellerProduct';
    const RESOURCE_ACCESS_ALL_SELLER = 'Sway_AdvancedPermissions::ManagerALlProduct';
    const RESOURCE_ACCESS_ALL_SHIPPING_HISTORY = 'Sway_DoveExpressShipping::ManagerALlBill';

    /**
     * @var \Magento\Sales\Api\OrderRepositoryInterface
     */
    private $orderRepository;

    /**
     * @var AuthorizationInterface
     */
    private $_authorization;

    /**
     * @var \Magento\Backend\Model\Auth\Session
     */
    private $_authSession;

    /**
     * @var ManagerInterface
     */
    private $messageManager;

    /**
     * @var UrlInterface
     */
    private $backendUrl;

    /**
     * @var ResponseInterface
     */
    private $response;

    /**
     * @param ResponseInterface $response
     * @param UrlInterface $backendUrl
     * @param ManagerInterface $messageManager
     * @param \Magento\Sales\Api\OrderRepositoryInterface $orderRepository
     * @param AuthorizationInterface $_authorization
     * @param \Magento\Backend\Model\Auth\Session $authSession
     * @param Context $context
     */
    public function __construct(
        ResponseInterface $response,
        \Magento\Backend\Model\UrlInterface $backendUrl,
        \Magento\Framework\Message\ManagerInterface $messageManager,
        \Magento\Sales\Api\OrderRepositoryInterface $orderRepository,
        AuthorizationInterface $_authorization,
        \Magento\Backend\Model\Auth\Session $authSession,
        Context $context
    ) {
        $this->response = $response;
        $this->backendUrl = $backendUrl;
        $this->messageManager = $messageManager;
        $this->orderRepository = $orderRepository;
        $this->_authorization = $_authorization;
        $this->_authSession = $authSession;
        parent::__construct($context);
    }

    /**
     * @return void
     */
    public function redirectHome()
    {
        if (!$this->_authSession->getUser()) {
            return;
        }

        $this->messageManager->addErrorMessage(__('Access Denied'));

        if ($this->_request->getActionName() == 'index') {
            $page = $this->backendUrl->getStartupPageUrl();
            $url = $this->backendUrl->getUrl($page);
        } else {
            $url = $this->backendUrl->getUrl('*/*');
        }

        $this->response->setRedirect($url)->sendResponse();
    }

    /**
     * @param  string $roleName
     * @return bool
     */
    public function isAllowed($roleName)
    {
        return $this->_authorization->isAllowed($roleName);
    }

    /**
     * @return mixed
     */
    public function getCurrentUserId()
    {
        return $this->getCurrentUser() ? $this->getCurrentUser()->getId() : null;
    }

    /**
     * @return \Magento\User\Model\User|null
     */
    public function getCurrentUser()
    {
        return $this->_authSession->getUser();
    }
}
