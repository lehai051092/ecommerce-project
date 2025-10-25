<?php

namespace Sway\Shipping\Cron;

use Magento\Framework\App\Cache\Frontend\Pool;
use Magento\Framework\App\Cache\TypeListInterface;
use Magento\Framework\App\Config\Storage\WriterInterface;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\Stdlib\DateTime\DateTime;
use Magento\Framework\Stdlib\DateTime\TimezoneInterface;
use Magento\Shipping\Model\Config;

class UpdateShipping
{
    private Config $shipConfig;
    private WriterInterface $configWriter;
    private TimezoneInterface $timezone;
    private DateTime $date;
    private TypeListInterface $cacheTypeList;
    private Pool $cacheFrontendPool;

    public function __construct(
        Config                   $shipConfig,
        TimezoneInterface        $timezone,
        DateTime                 $date,
        TypeListInterface        $cacheTypeList,
        Pool                     $cacheFrontendPool,
        WriterInterface          $configWriter
    ) {
        $this->shipConfig = $shipConfig;
        $this->timezone = $timezone;
        $this->date = $date;
        $this->cacheTypeList = $cacheTypeList;
        $this->cacheFrontendPool = $cacheFrontendPool;
        $this->configWriter = $configWriter;
    }

    /**
     * Execute the cron
     *
     * @return void
     */
    public function execute()
    {
        $activeCarriers = $this->shipConfig->getActiveCarriers();
        $nowTimeHours = $this->date->date('H');
        if ($nowTimeHours >= 10 && $nowTimeHours < 17) {
            $toDayDate = $this->date->date('Y-m-d');
            foreach ($activeCarriers as $carrierCode => $carrierModel) {
                $configPath = 'carriers/' . $carrierCode . '/name';
                switch ($carrierCode) {
                    case "dove_express_shipping":
                        $dateShipping = $this->date->date('D, d M y', strtotime($toDayDate . " +2 days"));
                        $textShipping = "Nhận hàng vào " . $this->timezone->formatDate($dateShipping, 0);
                        $this->configWriter->save($configPath, $textShipping);
                        break;
                    case "dove_express_delivery_shipping":
                        $dateDeliveryShipping = $this->date->date('D, d M y', strtotime($toDayDate . " +4 days"));
                        $textDeliveryShipping = "Nhận hàng vào " . $this->timezone->formatDate($dateDeliveryShipping, 0);
                        $this->configWriter->save($configPath, $textDeliveryShipping);
                        break;
                    default:
                        break;
                }
            }
            $types = ['config', 'full_page'];
            foreach ($types as $type) {
                $this->cacheTypeList->cleanType($type);
            }
            foreach ($this->cacheFrontendPool as $cacheFrontend) {
                $cacheFrontend->getBackend()->clean();
            }
        }
    }
}
