<?php
declare(strict_types=1);

namespace Sway\VietnamLocation\Setup\Patch\Data;

use Exception;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Setup\Patch\DataPatchInterface;
use Magento\Framework\Setup\Patch\PatchVersionInterface;
use Sway\VietnamLocation\Model\Setup\LocationData;

class InstallVietnamLocationData implements DataPatchInterface, PatchVersionInterface
{
    /**
     * @var LocationData
     */
    private $locationData;

    /**
     * InstallDataVietnamProvinces constructor.
     * @param LocationData $locationData
     */
    public function __construct(
        LocationData $locationData
    ) {
        $this->locationData = $locationData;
    }

    /**
     * @inheritdoc
     * @throws LocalizedException|\JsonException
     * @throws Exception
     */
    public function apply()
    {
        $this->locationData->installVietnamLocationData(['Sway_VietnamLocation::fixtures/sway_vietnam_location.csv']);

        return $this;
    }

    /**
     * {@inheritdoc}
     */
    public static function getDependencies()
    {
        return [];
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
