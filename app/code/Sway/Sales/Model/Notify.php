<?php
declare(strict_types=1);

namespace Sway\Sales\Model;

use Magento\Customer\Api\CustomerRepositoryInterface;
use Magento\Framework\App\Area;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\Mail\Template\TransportBuilder;
use Magento\Framework\Translate\Inline\StateInterface;
use Magento\Store\Model\StoreManagerInterface;
use Psr\Log\LoggerInterface;

class Notify
{
    /**
     * @var ScopeConfigInterface
     */
    protected $scopeConfig;

    /**
     * @var LoggerInterface
     */
    protected $logger;

    /**
     * @var TransportBuilder
     */
    protected $transportBuilder;

    /**
     * @var StoreManagerInterface
     */
    protected $storeManager;

    /**
     * @var StateInterface
     */
    protected $inlineTranslation;
    /**
     * @var CustomerRepositoryInterface
     */
    protected $customerRepository;

    /**
     * Gerenal email status (sender email)
     */
    const XML_PATH_EMAIL_GERENAL_EMAIL = 'trans_email/ident_general/email';

    /**
     * Gerenal email status (sender name)
     */
    const XML_PATH_EMAIL_GERENAL_NAME = 'trans_email/ident_general/name';


    /**
     * @param LoggerInterface $logger
     * @param TransportBuilder $transportBuilder
     * @param StoreManagerInterface $storeManager
     * @param StateInterface $state
     * @param ScopeConfigInterface $scopeConfig
     * @param CustomerRepositoryInterface $customerRepository
     */
    public function __construct(
        LoggerInterface       $logger,
        TransportBuilder      $transportBuilder,
        StoreManagerInterface $storeManager,
        StateInterface        $state,
        ScopeConfigInterface  $scopeConfig,
        CustomerRepositoryInterface $customerRepository
    )
    {
        $this->logger = $logger;
        $this->scopeConfig = $scopeConfig;
        $this->transportBuilder = $transportBuilder;
        $this->storeManager = $storeManager;
        $this->inlineTranslation = $state;
        $this->customerRepository = $customerRepository;
    }

    /**
     * @param $customerId
     * @param $order
     * @param $template
     * @return void
     * @throws \Magento\Framework\Exception\LocalizedException
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     */
    public function sendEmail($customerId, $order,$template)
    {
        $customer = $this->getCustomerById($customerId);
        try {
            $customerName = $customer->getFirstname() . $customer->getLastname() . $customer->getMiddlename();
            $receiverInfo = [
                'name' => $customerName,
                'email' => $customer->getEmail()
            ];
            $templateOptions = [
                'area' => Area::AREA_FRONTEND,
                'store' => $this->storeManager->getStore()->getId()
            ];

            $templateVars = [
                'store' => $this->storeManager->getStore(),
                'customer_email' => $order->getCustomerEmail(),
                'increment_id' => $order->getIncrementId(),
                'order_id' => $order->getId(),
                'base_url' =>$this->storeManager->getStore()->getBaseUrl(\Magento\Framework\UrlInterface::URL_TYPE_WEB)
            ];

            $this->inlineTranslation->suspend();

            $transport = $this->transportBuilder->setTemplateIdentifier($template)
                ->setTemplateOptions($templateOptions)
                ->addTo($receiverInfo['email'], $receiverInfo['name'])
                ->setTemplateVars($templateVars)
                ->setFrom('general')
                ->getTransport();
            $transport->sendMessage();
        } catch (\Exception $e) {
            $this->logger->critical($e);
        }
    }

    /**
     * @param $customerId
     * @return \Magento\Customer\Api\Data\CustomerInterface
     * @throws \Magento\Framework\Exception\LocalizedException
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     */
    public function getCustomerById($customerId)
    {
        return $this->customerRepository->getById($customerId);
    }

}
