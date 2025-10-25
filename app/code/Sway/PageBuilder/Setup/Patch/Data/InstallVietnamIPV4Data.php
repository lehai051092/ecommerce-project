<?php
declare(strict_types=1);

namespace Sway\PageBuilder\Setup\Patch\Data;

use Magento\Framework\Setup\Patch\DataPatchInterface;
use Sway\PageBuilder\Model\Setup\IPV4Data;

class InstallVietnamIPV4Data implements DataPatchInterface
{
    /**
     * @var IPV4Data
     */
    private $iPV4Data;

    /**
     * InstallVietnamIPV4Data constructor.
     * @param IPV4Data $iPV4Data
     */
    public function __construct(
        IPV4Data $iPV4Data
    ) {
        $this->iPV4Data = $iPV4Data;
    }

    /**
     * {@inheritdoc}
     */
    public function apply()
    {
        $this->iPV4Data->installVietnamIPV4Data();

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
    public function getAliases()
    {
        return [];
    }
}
