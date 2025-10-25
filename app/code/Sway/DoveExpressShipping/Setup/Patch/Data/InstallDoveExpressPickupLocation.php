<?php
declare(strict_types=1);

namespace Sway\DoveExpressShipping\Setup\Patch\Data;

use Exception;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Setup\Patch\DataPatchInterface;
use Magento\Framework\Setup\Patch\PatchVersionInterface;
use Sway\DoveExpressShipping\Model\Setup\PickupLocation;

class InstallDoveExpressPickupLocation implements DataPatchInterface, PatchVersionInterface
{
    /**
     * @var PickupLocation
     */
    private $pickupLocation;

    /**
     * InstallDataVietnamProvinces constructor.
     * @param PickupLocation $pickupLocation
     */
    public function __construct(
        PickupLocation $pickupLocation
    ) {
        $this->pickupLocation = $pickupLocation;
    }

    /**
     * @inheritdoc
     * @throws LocalizedException
     * @throws Exception
     */
    public function apply()
    {
        $this->pickupLocation->install(['Sway_DoveExpressShipping::fixtures/sway_dove_express_location.csv']);

        return $this;
    }

    /**
     * {@inheritdoc}
     */
    public static function getDependencies()
    {
        return [
            AddSwayDoveExpressPickupStoreProductAttribute::class,
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function getAliases(): array
    {
        return [];
    }

    /**
     * {@inheritdoc}
     */
    public static function getVersion()
    {
        return '2.4.5';
    }
}
