<?php
declare(strict_types=1);

namespace Sway\Theme\Setup;

use Magento\Framework\Setup;
use Sway\Theme\Model\Block;

class InstallerNewFooter implements Setup\SampleData\InstallerInterface
{
    /**
     * @var Block
     */
    private $block;

    /**
     * @param Block $block
     */
    public function __construct(
        Block $block
    ) {
        $this->block = $block;
    }

    /**
     * {@inheritdoc}
     */
    public function install()
    {
        $this->block->install(
            [
                'Sway_Theme::fixtures/block/cms_footer_block.csv'
            ]
        );
    }
}

