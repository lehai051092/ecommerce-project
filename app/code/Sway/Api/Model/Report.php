<?php

namespace Sway\Api\Model;

use Magento\Catalog\Model\ResourceModel\Product\CollectionFactory as ProductCollectionFactory;
use Magento\Customer\Model\ResourceModel\Visitor\CollectionFactory as VisitorCollectionFactory;
use Magento\Framework\Webapi\Rest\Request;
use Magento\Framework\Webapi\Rest\Response;
use Magento\Sales\Model\ResourceModel\Order\CollectionFactory as OrderCollectionFactory;
use Sway\Api\Api\ReportInterface;
use Sway\Api\Helper\Data as ApiHelper;
use Webkul\Marketplace\Helper\Data as WkHelper;
use Magento\Framework\Encryption\EncryptorInterface;
use Magento\Framework\Stdlib\DateTime\TimezoneInterface;

class Report implements ReportInterface
{
    const STATUS_ORDER_FAILED = ['pending', 'pending_payment', "canceled"];
    const XML_PATH_GOV_REPORT = 'report_gov/general/';
    /**
     * @var Response
     */
    protected Response $response;

    /**
     * @var Request
     */
    protected Request $request;

    /**
     * @var ProductCollectionFactory
     */
    protected ProductCollectionFactory $productCollectionFactory;

    /**
     * @var WkHelper
     */
    protected WkHelper $wkHelper;
    /**
     * @var ApiHelper
     */
    protected ApiHelper $helperData;
    /**
     * @var EncryptorInterface
     */
    protected EncryptorInterface $encryptor;
    /**
     * @var VisitorCollectionFactory
     */
    protected VisitorCollectionFactory $visitorCollectionFactory;
    /**
     * @var TimezoneInterface
     */
    protected TimezoneInterface $timezoneInterface;
    /**
     * @var OrderCollectionFactory
     */
    protected OrderCollectionFactory $orderCollectionFactory;
    /**
     * @var ApiHelper
     */
    protected ApiHelper $helperDataApi;

    /**
     * @param Response $response
     * @param Request $request
     * @param ProductCollectionFactory $productCollectionFactory
     * @param OrderCollectionFactory $orderCollectionFactory
     * @param ApiHelper $helperDataApi
     * @param WkHelper $wkHelper
     * @param EncryptorInterface $encryptor
     * @param Visitor $visitors
     * @param TimezoneInterface $timezoneInterface
     */
    public function __construct(
        Response                 $response,
        Request                  $request,
        ProductCollectionFactory $productCollectionFactory,
        OrderCollectionFactory   $orderCollectionFactory,
        ApiHelper                $helperDataApi,
        WkHelper                 $wkHelper,
        EncryptorInterface       $encryptor,
        VisitorCollectionFactory $visitorCollectionFactory,
        TimezoneInterface        $timezoneInterface
    )
    {
        $this->timezoneInterface = $timezoneInterface;
        $this->response = $response;
        $this->request = $request;
        $this->productCollectionFactory = $productCollectionFactory;
        $this->wkHelper = $wkHelper;
        $this->orderCollectionFactory = $orderCollectionFactory;
        $this->helperDataApi = $helperDataApi;
        $this->encryptor = $encryptor;
        $this->visitorCollectionFactory = $visitorCollectionFactory;
    }

    public function execute()
    {
        $params = array_change_key_case($this->request->getBodyParams());
        $userName = array_key_exists('username', $params) ? $params['username'] : null;
        $active = $this->getConfig("enable");
        $acceptUser = $this->getConfig("user_name");
        $acceptPassword = $this->encryptor->decrypt($this->getConfig("password"));
        $passWord = array_key_exists('password', $params) ? $params['password'] : null;
        if (!$active) {
            return $this->helperDataApi->responseServerError("Bạn không có quyền xem báo cáo");
        }
        if ($userName != $acceptUser || $passWord != $acceptPassword) {
            return $this->helperDataApi->responseServerError("Thông tin đăng nhập chưa chính xác, vui lòng kiểm tra lại!");
        }

        $data = [
            "soLuongTruyCap" => $this->countCustomerVisitor(),
            "soNguoiBan" => $this->countSeller(),
            "soNguoiBanMoi" => $this->countSeller("new"),
            "tongSoSanPham" => $this->countProduct(),
            "soSanPhamMoi" => $this->countProduct("new"),
            "soLuongGiaoDich" => $this->countOrderData(),
            "tongSoDonHangThanhCong" => $this->countOrderData("success"),
            "tongSoDonHangKhongThanhCong" => $this->countOrderData("fail"),
            "tongGiaTriGiaoDich" => $this->countOrderData("totalAmount")
        ];
        return $this->helperDataApi->responseApi($data, 200);
    }

    /**
     * @param $code
     * @param $storeId
     * @return mixed
     */
    public function getConfig($code, $storeId = null)
    {
        return $this->helperDataApi->getConfigValue(self::XML_PATH_GOV_REPORT . $code, $storeId);
    }

    /**
     * @return int
     */
    public function countCustomerVisitor()
    {
        $collection = $this->visitorCollectionFactory->create();
        $collection->addFieldToSelect("*")->load();
        return count($collection) ?? 0;
    }

    /**
     * @param string $state
     * @return int
     */
    public function countSeller(string $state = "all")
    {
        $sellerCollection = $this->wkHelper->getSellerCollection();
        $sellerCollection->addFieldToSelect('*');
        if ($state == 'new') {
            $fromDateFilter = $this->getDateFrom();
            $sellerCollection->addFieldToFilter("created_at", ['from' => $fromDateFilter]);
        }
        $sellerCollection->getSelect()->group('seller_id');
        return count($sellerCollection) ?? 0;
    }

    /**
     * @param string $state
     * @return int
     */
    public function countProduct(string $state = "all")
    {
        $productCollection = $this->productCollectionFactory->create();
        $productCollection->addFieldToSelect('*');
        if ($state == 'new') {
            $fromDateFilter = $this->getDateFrom();
            $productCollection->addFieldToFilter("created_at", ['from' => $fromDateFilter]);
        }
        return count($productCollection) ?? 0;
    }

    /**
     * @param string $state
     * @return int
     */
    public function countOrderData(string $state = "all")
    {
        $orderCollection = $this->orderCollectionFactory->create()->addAttributeToSelect('*');
        $fromDateFilter = $this->getDateFrom();
        $orderCollection->addFieldToFilter("created_at", ['from' => $fromDateFilter]);
        if ($state == 'fail') {
            $orderCollection->addFieldToFilter("status", ['in' => self::STATUS_ORDER_FAILED]);
            return count($orderCollection) ?? 0;
        }
        if ($state == 'success') {
            $orderCollection->addFieldToFilter("status", ['nin' => self::STATUS_ORDER_FAILED]);
            return count($orderCollection) ?? 0;
        }
        if ($state == 'totalAmount') {
            $totalAmount = $shippingAmount = 0;
            $orderCollection->addFieldToFilter("status", ['nin' => self::STATUS_ORDER_FAILED]);
            if (count($orderCollection)) {
                foreach ($orderCollection as $order) {
                    $totalAmount += $order->getGrandTotal();
                    $shippingAmount += $order->getShippingAmount();
                }
            }
            return $totalAmount;
        }
        return count($orderCollection) ?? 0;

    }

    /**
     * @return string
     */
    public function getDateFrom()
    {
        $year = $this->timezoneInterface->date()->format('Y');
        return "$year-01-01 00:00:00";
    }
}
