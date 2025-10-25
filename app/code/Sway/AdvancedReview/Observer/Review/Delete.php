<?php

namespace Sway\AdvancedReview\Observer\Review;

use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;

class Delete implements ObserverInterface
{
    /**
     * @var \Sway\AdvancedReview\Api\ImagesRepositoryInterface
     */
    private $imagesRepository;

    public function __construct(\Sway\AdvancedReview\Model\Repository\ImagesRepository $imagesRepository)
    {
        $this->imagesRepository = $imagesRepository;
    }

    /**
     * @param Observer $observer
     */
    public function execute(Observer $observer)
    {
        $review = $observer->getObject();
        if ($review) {
            $this->imagesRepository->deleteByReviewId($review->getId());
        }
    }
}
