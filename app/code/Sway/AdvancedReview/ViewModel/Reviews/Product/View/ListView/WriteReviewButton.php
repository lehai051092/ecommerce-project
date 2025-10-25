<?php

declare(strict_types=1);

namespace Sway\AdvancedReview\ViewModel\Reviews\Product\View\ListView;

use Sway\AdvancedReview\Helper\BlockHelper;
use Magento\Framework\View\Element\Block\ArgumentInterface;

class WriteReviewButton implements ArgumentInterface
{
    /**
     * @var BlockHelper
     */
    private $blockHelper;

    public function __construct(
        BlockHelper $blockHelper
    ) {
        $this->blockHelper = $blockHelper;
    }

    public function isCanRender(): bool
    {
        return $this->blockHelper->isAllowGuest();
    }

    public function getButtonUrl(): string
    {
        return '#review-form';
    }
}
