<?php

namespace Sway\SplitOrder\Plugin;

use Laminas\Soap\Client\Local;
use Magento\Checkout\Api\Data\ShippingInformationInterfaceFactory;
use Magento\Checkout\Api\Data\ShippingInformationInterface;
use Magento\Checkout\Api\ShippingInformationManagementInterface;
use Magento\Customer\Api\AddressRepositoryInterface;
use Magento\Framework\App\ResourceConnection;
use Magento\Framework\Event\ManagerInterface;
use Magento\Framework\Exception\LocalizedException;
use Magento\Quote\Api\CartRepositoryInterface;
use Magento\Quote\Api\Data\AddressInterfaceFactory;
use Magento\Quote\Model\QuoteFactory;
use Magento\Quote\Model\QuoteManagement;
use Mirasvit\Rewards\Helper\Purchase;
use Sway\SplitOrder\Api\QuoteHandlerInterface;
use Sway\SplitOrder\Logger\Logger;

/**
 * Class Sway\SplitOrder\Plugin\SplitQuote
 */
class SplitQuote
{
    /**
     * @var CartRepositoryInterface
     */
    private $quoteRepository;

    /**
     * @var QuoteFactory
     */
    private $quoteFactory;

    /**
     * @var ManagerInterface
     */
    private $eventManager;


    /**
     * @var QuoteHandlerInterface
     */
    private $quoteHandler;

    /**
     * @var \Magento\Customer\Api\AddressRepositoryInterface
     */
    private $addressRepository;

    /**
     * @var ShippingInformationInterfaceFactory
     */
    private $shippingInformationInterfaceFactory;

    /**
     * @var \Magento\Checkout\Api\ShippingInformationManagementInterface
     */
    private $shippingInformationManagement;

    /**
     * @var \Magento\Framework\App\ResourceConnection
     */
    private $resource;

    /**
     * @var \Magento\Quote\Api\Data\AddressInterfaceFactory
     */
    private $addressFactory;

    /**
     * @var \Sway\SplitOrder\Logger\Logger
     */
    private $logger;

    /**
     * @var Purchase
     */
    private $purchase;

    /**
     * @param AddressInterfaceFactory $addressFactory
     * @param ResourceConnection $resource
     * @param ShippingInformationManagementInterface $shippingInformationManagement
     * @param ShippingInformationInterfaceFactory $shippingInformationInterfaceFactory
     * @param AddressRepositoryInterface $addressRepository
     * @param CartRepositoryInterface $quoteRepository
     * @param QuoteFactory $quoteFactory
     * @param ManagerInterface $eventManager
     * @param QuoteHandlerInterface $quoteHandler
     * @param Logger $logger
     * @param Purchase $purchase
     */
    public function __construct(
        \Magento\Quote\Api\Data\AddressInterfaceFactory              $addressFactory,
        \Magento\Framework\App\ResourceConnection                    $resource,
        \Magento\Checkout\Api\ShippingInformationManagementInterface $shippingInformationManagement,
        ShippingInformationInterfaceFactory                          $shippingInformationInterfaceFactory,
        \Magento\Customer\Api\AddressRepositoryInterface             $addressRepository,
        CartRepositoryInterface                                      $quoteRepository,
        QuoteFactory                                                 $quoteFactory,
        ManagerInterface                                             $eventManager,
        QuoteHandlerInterface                                        $quoteHandler,
        \Sway\SplitOrder\Logger\Logger                               $logger,
        Purchase                                                     $purchase
    )
    {
        $this->addressFactory = $addressFactory;
        $this->resource = $resource;
        $this->shippingInformationManagement = $shippingInformationManagement;
        $this->shippingInformationInterfaceFactory = $shippingInformationInterfaceFactory;
        $this->addressRepository = $addressRepository;
        $this->quoteRepository = $quoteRepository;
        $this->quoteFactory = $quoteFactory;
        $this->eventManager = $eventManager;
        $this->quoteHandler = $quoteHandler;
        $this->logger = $logger;
        $this->purchase = $purchase;
    }

    /**
     * Places an order for a specified cart.
     *
     * @param QuoteManagement $subject
     * @param callable $proceed
     * @param int $cartId
     * @param string $payment
     * @return array|void
     * @throws LocalizedException|\Throwable
     * @SuppressWarnings(PHPMD.UnusedFormalParameter)
     * @see \Magento\Quote\Api\CartManagementInterface
     */
    public function aroundPlaceOrder(QuoteManagement $subject, callable $proceed, $cartId, $payment = null)
    {
        $this->logger->info(__METHOD__);
        try {
            /** @var \Magento\Quote\Model\Quote $currentQuote */
            $currentQuote = $this->quoteRepository->getActive($cartId);

            // Separate all items in quote into new quotes.
            $quotes = $this->quoteHandler->normalizeQuotes($currentQuote);
            if (empty($quotes)) {
                return array_values([($proceed($cartId, $payment))]);
            }
            /** @var \Magento\Sales\Api\Data\OrderInterface[] $orders */
            $orders = [];
            $orderIds = [];
            $this->resource->getConnection()->beginTransaction();
            $addresses = $this->quoteHandler->collectAddressesData($currentQuote);
            $lastOrderId = false;
            $secondOrderAfterSplit = 0;

            foreach ($quotes as $items) {
                $oldItems = $items;
                $carrierCode = $items[0]->getSelectedShippingCarrierCode();
                $methodCode = $items[0]->getSelectedShippingMethod();
                $totalPointHasSpend = 0;

                /** @var \Magento\Quote\Model\Quote $split */
                $split = $this->quoteFactory->create();

                // Set all customer definition data.
                $this->quoteHandler->setCustomerData($currentQuote, $split);

                // Map quote items.
                /** @var \Magento\Quote\Model\Quote\Item $item */
                $customerAddressId = false;
                foreach ($items as $item) {
                    // Add item by item.
                    $customerAddressId = $item->getSelectedShippingAddressId();
                    $item->setId(null);
                    $split->addItem($item);
                }
                $split->setCouponCode($currentQuote->getCouponCode());
                $split->setTotalsCollectedFlag(false)->collectTotals();

                if ($customerAddressId) {
                    $customerAddress = $this->addressRepository->getById($customerAddressId);
                    $newBilling = $currentQuote->getBillingAddress()
                        ->importCustomerAddressData($customerAddress)
                        ->getData();
                    unset($newBilling['id']);
                    unset($newBilling['quote_id']);
                    $newShipping = $currentQuote->getShippingAddress()
                        ->importCustomerAddressData($customerAddress);
                    $newShipping = $newShipping->getData();
                    unset($newShipping['id']);
                    unset($newShipping['quote_id']);
                    $addresses = [
                        'payment' => $currentQuote->getPayment()->getMethod(),
                        'billing' => $newBilling,
                        'shipping' => $newShipping
                    ];
                }
                $this->quoteHandler->populateQuote($quotes, $split, $items, $addresses, $payment);

                $this->quoteRepository->save($split);
                $customerAddress = $this->addressRepository->getById($customerAddressId);
                /** @var \Magento\Quote\Model\Quote\Address $address */
                $address = $this->addressFactory->create();
                $address->importCustomerAddressData($customerAddress);


                $shippingInformation = $this->shippingInformationInterfaceFactory->create([
                    'data' => [
                        ShippingInformationInterface::BILLING_ADDRESS => $address,
                        ShippingInformationInterface::SHIPPING_ADDRESS => $address,
                        ShippingInformationInterface::SHIPPING_CARRIER_CODE => $carrierCode,
                        ShippingInformationInterface::SHIPPING_METHOD_CODE => $methodCode,
                    ],
                ]);

                $this->shippingInformationManagement->saveAddressInformation(
                    $split->getId(),
                    $shippingInformation
                );
                /** @var \Magento\Quote\Model\Quote $split */
                $split = $this->quoteRepository->get($split->getId());
                $this->eventManager->dispatch(
                    'sway_split_order_child_quote_save_before',
                    ['quote' => $currentQuote, 'child_quote' => $split]
                );

                $split->save();

                $this->eventManager->dispatch(
                    'checkout_submit_before',
                    ['quote' => $split]
                );
                $order = $subject->submit($split);
                $this->savesOrderDiscount($order, $currentQuote, $oldItems);
                if($secondOrderAfterSplit != 0) {
                    $purchase = $this->purchase->getByQuote($secondOrderAfterSplit);
                    $spendPointPerOrder = ($purchase && $purchase->getSpendPoints() > 0) ? $purchase->getSpendPoints() : 0;
                    $totalPointHasSpend += $spendPointPerOrder;
                }

                $this->eventManager->dispatch(
                    'sway_child_order_submit_before',
                    [
                        'quote' => $currentQuote,
                        'child_quote' => $split,
                        'order' => $order,
                        'point_has_spend' =>$totalPointHasSpend
                    ]
                );
                $orders[] = $order;
                $lastOrderId = $order->getId();
                $orderIds[$order->getId()] = $order->getIncrementId();
                $this->eventManager->dispatch(
                    'checkout_submit_all_after_market_place',
                    ['orders' => $orders, 'quote' => $split, 'last_order_id' => $lastOrderId, "order" => $order]
                );
                $secondOrderAfterSplit = $split->getId();
            }

            $currentQuote->setIsActive(false)->setIsMultiShipping(1);
            $this->toSaveQuote($currentQuote);
            if (isset($order) && isset($split)) {
                $this->quoteHandler->defineSessions($split, $order, $orderIds);

            }

            $this->eventManager->dispatch(
                'checkout_submit_all_after',
                ['orders' => $orders, 'quote' => $currentQuote, 'last_order_id' => $lastOrderId]
            );

            $this->resource->getConnection()->commit();

            return $lastOrderId;
        } catch (\Exception $exception) {
            $this->logger->error($exception->getMessage());
            $this->logger->critical($exception);
            $this->resource->getConnection()->rollBack();
            throw $exception;
        } catch (\Throwable $e) {
            $this->logger->critical($e);
            $this->resource->getConnection()->rollBack();
            throw $e;
        }
    }

    /**
     * Save quote
     *
     * @param \Magento\Quote\Api\Data\CartInterface $quote
     * @return \Sway\SplitOrder\Plugin\SplitQuote
     */
    private function toSaveQuote($quote)
    {
        $this->quoteRepository->save($quote);

        return $this;
    }

    /**
     * @param $order
     * @param $currentQuote
     * @param $aaa
     * @return mixed
     */
    public function savesOrderDiscount($order, $currentQuote, $oldItems)
    {
        $tax = 0.0;
        $finalPrice = 0.0;
        $allDiscount = 0.0;
        $allSubTotal = 0.0;

        foreach ($currentQuote->getAllVisibleItems() as $currentItem) {
            $this->logger->info(get_class($currentItem));
            $allDiscount += $currentItem->getDiscountAmount();
            $allSubTotal += $currentItem->getRowTotal();
            foreach ($oldItems as $oldItem) {
                if ($currentItem->getSku() == $oldItem->getSku()) {
                    $tax += $currentItem->getData('tax_amount');
                    $finalPrice += ($currentItem->getPrice() * $currentItem->getQty());
                    $productCustomOptions = [];
                    foreach ($currentItem->getOptionsByCode() as $quoteItemOption) {
                        if ($quoteItemOption->getCode() === 'info_buyRequest') {
                            $productOptions = json_decode($quoteItemOption->getValue(), true);
                            $this->logger->info(print_r($productOptions, true));
                            if (isset($productOptions['options']) && is_array($productOptions['options'])) {
                                $productCustomOptions = $productOptions['options'];
                            }
                            break;
                        }
                    }
                    $this->logger->info(print_r($productCustomOptions, true));
                    $this->logger->info($order->getId());
                    // Lấy tất cả các mục trong đơn hàng
                    if ($productCustomOptions) {
                        foreach ($order->getAllItems() as $orderItem) {
                            if ($orderItem->getProductId() == $currentItem->getProductId()) {
                                $orderItem->setProductOptions($productCustomOptions);
                                $orderItem->setSku($currentItem->getSku());
                                $orderItem->setPrice($currentItem->getPrice());
                                $orderItem->setRowTotal($currentItem->getRowTotal());
                                $orderItem->setBaseRowTotal($currentItem->getBaseRowTotal());
                                $orderItem->setBasePrice($currentItem->getBasePrice());
                                $orderItem->setPriceInclTax($currentItem->getPriceInclTax());
                                $orderItem->setBasePriceInclTax($currentItem->getBasePriceInclTax());
                                $orderItem->setRowTotalInclTax($currentItem->getRowTotalInclTax());
                                $orderItem->setBaseRowTotalInclTax($currentItem->getBaseRowTotalInclTax());
                            }
                        }
                    }
                }
            }
        }

        $shipping = $order->getData('base_shipping_amount');
        if ($allSubTotal != 0) {
            $percentDiscount = (float)$finalPrice / $allSubTotal;
            $discountAmount = round($allDiscount * $percentDiscount);
            $spendPointsAmount = round($this->purchase->getByQuote($currentQuote->getId())->getSpendAmount() * $percentDiscount);
            $couponAmount = $discountAmount - $spendPointsAmount;

            $discountForItem = $discountAmount;
            if (count($order->getAllVisibleItems()) > 0) {
                $discountForItem = $discountAmount / count($order->getAllVisibleItems());
            }

            // Recollect totals into the quote.
            $grandTotal = (($finalPrice + $shipping + $tax) - $discountAmount);
            $order->setBaseSubtotal($finalPrice);
            $order->setSubtotal($finalPrice);
            $order->setDiscountAmount($discountAmount);
            $order->setBaseDiscountAmount($discountAmount);
            $order->setTaxAmount($tax);
            $order->setBaseTaxAmount($tax);
            $order->setBaseGrandTotal($grandTotal);
            $order->setGrandTotal($grandTotal);
            $order->setData('discount_coupon_amount', $couponAmount);
            $order->setData('discount_point_amount', $spendPointsAmount);

            foreach ($order->getAllVisibleItems() as $orderItem) {
                $orderItem->setDiscountAmount($discountForItem);
                $orderItem->setBaseDiscountAmount($discountForItem);
            }
        }
        return $order;
    }

    /**
     * @param array $orderIds
     * @return array
     */
    private function getOrderKeys($orderIds)
    {
        $orderValues = [];
        foreach (array_keys($orderIds) as $orderKey) {
            $orderValues[] = (string)$orderKey;
        }
        return array_values($orderValues);
    }
}
