<?php
declare(strict_types=1);

namespace Sway\Reward\Block\Checkout;

use Magento\Checkout\Block\Checkout\LayoutProcessorInterface;

/**
 * Class Sway\Reward\Block\Checkout\LayoutProcessor
 */
class LayoutProcessor implements LayoutProcessorInterface
{
    /**
     * @param  $jsLayout
     * @return array
     */
    public function process($jsLayout)
    {
        // Apply point
        $rewardForm = $jsLayout['components']['checkout']['children']['steps']['children']['billing-step']['children']['payment']['children']['afterMethods']['children']['rewards-form'];
        unset($jsLayout['components']['checkout']['children']['steps']['children']['billing-step']['children']['payment']['children']['afterMethods']['children']['rewards-form']);
        $rewardForm['sortOrder'] = 50;

        $jsLayout['components']['checkout']['children']['sidebar']['children']['after_summary_additional']['children'] = array_merge( ['rewardForm' => $rewardForm], $jsLayout['components']['checkout']['children']['sidebar']['children']['after_summary_additional']['children']);

        return $jsLayout;
    }
}
