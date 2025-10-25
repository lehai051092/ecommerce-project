<?php
declare(strict_types=1);

namespace Sway\Theme\Setup\Patch\Data;

use Magento\Framework\Setup;
use Magento\Framework\Setup\Patch\DataPatchInterface;
use Magento\Framework\Setup\Patch\PatchVersionInterface;
use Sway\Theme\Setup\InstallerNewFooter;

/**
 * Class InstallNewFooterBlock
 * @package Magento\CmsSampleData\Setup\Patch\Data
 */
class InstallNewFooterBlock implements DataPatchInterface, PatchVersionInterface
{
    /**
     * @var Setup\SampleData\Executor
     */
    protected $executor;

    /**
     * @var InstallerNewFooter
     */
    protected $installer;

    /**
     * @param Setup\SampleData\Executor $executor
     * @param InstallerNewFooter $installer
     */
    public function __construct(
        Setup\SampleData\Executor $executor,
        InstallerNewFooter $installer
    ) {
        $this->executor = $executor;
        $this->installer = $installer;
    }

    /**
     * {@inheritdoc}
     */
    public function apply()
    {
        $this->executor->exec($this->installer);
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
    public static function getVersion()
    {
        return '2.0.0';
    }

    /**
     * {@inheritdoc}
     */
    public function getAliases()
    {
        return [];
    }
}
