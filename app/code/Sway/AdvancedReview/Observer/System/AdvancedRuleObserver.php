<?php

declare(strict_types=1);

namespace Sway\AdvancedReview\Observer\System;

use Sway\AdvancedReview\Model\Email\SalesRuleProvider;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;

class AdvancedRuleObserver implements ObserverInterface
{
    /**
     * Critical fields for generation new sales rule
     */
    public const DEPENDS_SALES_RULE_FIELD = [
        "Sway_advancedreview/coupons/discount_type",
        "Sway_advancedreview/coupons/discount_amount",
        "Sway_advancedreview/coupons/coupon_days",
        "Sway_advancedreview/coupons/coupon_uses",
        "Sway_advancedreview/coupons/uses_per_customer",
        "Sway_advancedreview/coupons/min_order",
    ];

    /**
     * @var CustomerGroupChecker
     */
    private $customerGroupChecker;

    /**
     * @var SalesRuleProvider
     */
    private $salesRuleProvider;

    /**
     * AdvancedRuleObserver constructor.
     * @param CustomerGroupChecker $customerGroupChecker
     * @param SalesRuleProvider $salesRuleProvider
     */
    public function __construct(
        CustomerGroupChecker $customerGroupChecker,
        SalesRuleProvider $salesRuleProvider
    ) {
        $this->customerGroupChecker = $customerGroupChecker;
        $this->salesRuleProvider = $salesRuleProvider;
    }

    /**
     * @param Observer $observer
     */
    public function execute(Observer $observer)
    {
        $event = $observer->getEvent();

        if ($this->customerGroupChecker->isChanged() ||
            array_intersect($event->getChangedPaths(), self::DEPENDS_SALES_RULE_FIELD)
        ) {
            $this->salesRuleProvider->initWebsiteRule((int) $event->getWebsite() ?? null);
        }
    }
}
