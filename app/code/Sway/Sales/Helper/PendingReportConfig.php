<?php

namespace Sway\Sales\Helper;

use Magento\Framework\App\Helper\AbstractHelper;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\App\Helper\Context;
use Magento\Store\Model\ScopeInterface;

/**
 * Class PendingReportConfig
 * @package MyNamespace\Sales\Helper
 */
class PendingReportConfig extends AbstractHelper
{
    const PENDING_REPORTS = 'reports/options/enable_pending_report';
    const WEBSITE = 'website';
    const STORE = 'store';
    const GROUP = 'group';

    /**
     * @var ScopeConfigInterface
     */
    protected $scopeConfig;
    public function __construct(
        Context $context,
        ScopeConfigInterface $scopeConfig
    ) {
        parent::__construct($context);
        $this->scopeConfig = $scopeConfig;
    }


    public function getPendingReportConfigVal($scope = null, $scopeId = null)
    {
        switch ($scope) {
            case self::WEBSITE:
                $storeScope = ScopeInterface::SCOPE_WEBSITE;
                break;
            case self::STORE:
                $storeScope = ScopeInterface::SCOPE_STORE;
                break;
            case self::GROUP:
                $storeScope = ScopeInterface::SCOPE_GROUP;
                break;
        }
        return $this->scopeConfig->getValue(self::PENDING_REPORTS, $storeScope, $scopeId);
    }

    public function isPendingReportEnabled($params)
    {
        $pendingReportEnabled = false;
        $pendingReportEnabledGlobally = false;

        if (isset($params['website'])) {
            $pendingReportEnabled = $this->getPendingReportConfigVal(self::WEBSITE, $params['website']);
        } else if (isset($params['store_ids'])) {
            $pendingReportEnabled = $this->getPendingReportConfigVal(self::STORE, $params['store_ids']);
        } else if (isset($params['group'])) {
            $pendingReportEnabled = $this->getPendingReportConfigVal(self::GROUP, $params['group']);
        } else {
            $pendingReportEnabledGlobally = $this->isPendingReportEnabledGlobally();
        }

        if (
            (isset($params['website']) && $pendingReportEnabled) ||
            (isset($params['store_ids']) && $pendingReportEnabled) ||
            (isset($params['group']) && $pendingReportEnabled) ||
            $pendingReportEnabledGlobally

        ) {
            return true;
        }
    }

    public function isPendingReportEnabledGlobally()
    {
        $WEBSITE_PENDING_REPORTS_ENABLED = $this->scopeConfig->getValue(self::PENDING_REPORTS, ScopeInterface::SCOPE_WEBSITE);
        $STORE_PENDING_REPORTS_ENABLED = $this->scopeConfig->getValue(self::PENDING_REPORTS, ScopeInterface::SCOPE_STORE);
        $GROUP_PENDING_REPORTS_ENABLED = $this->scopeConfig->getValue(self::PENDING_REPORTS, ScopeInterface::SCOPE_GROUP);
        if (
            ($WEBSITE_PENDING_REPORTS_ENABLED) ||
            ($STORE_PENDING_REPORTS_ENABLED) ||
            ($GROUP_PENDING_REPORTS_ENABLED)

        ) {
            return true;
        }
    }
}
