<?php

namespace Sway\AccountReview\Controller\Review;

use Magento\Framework\App\Action\Action;
use Magento\Framework\App\Action\Context;
use Magento\Framework\App\Action\HttpPostActionInterface;
use Magento\Review\Model\ReviewFactory;
use Magento\Framework\Controller\Result\Redirect;
use Magento\Framework\Exception\LocalizedException;
use Sway\AdvancedReview\Model\ImageUploader;
use Magento\Review\Model\RatingFactory;

class Save extends Action implements HttpPostActionInterface
{

    public $request;
    /**
     * @var \Sway\AdvancedReview\Model\ImagesFactory
     */
    public $imagesFactory;
    /**
     * @var \Sway\AdvancedReview\Model\Repository\ImagesRepository
     */
    public $imagesRepository;
    /**
     * @var ImageUploader
     */
    public $imageUploader;
    /**
     * @var ReviewFactory
     */
    public $reviewFactory;
    /**
     * @var RatingFactory
     */
    public $ratingFactory;
    /**
     * @var \Magento\Review\Model\Rating\Option\VoteFactory
     */
    public $ratingOptionVoteFactory;
    public function __construct(
        Context $context,
        \Magento\Framework\App\Request\Http $request,
        \Sway\AdvancedReview\Model\ImagesFactory $imagesFactory,
        \Sway\AdvancedReview\Model\Repository\ImagesRepository $imagesRepository,
        \Sway\AdvancedReview\Model\ImageUploader $imageUploader,
        \Magento\Review\Model\ReviewFactory $reviewFactory,
        \Magento\Review\Model\Rating\Option\VoteFactory $ratingOptionVoteFactory,
        RatingFactory $ratingFactory
    )
    {
        parent::__construct($context);
        $this->request = $request;
        $this->imagesFactory = $imagesFactory;
        $this->imagesRepository = $imagesRepository;
        $this->imageUploader = $imageUploader;
        $this->reviewFactory = $reviewFactory;
        $this->ratingFactory = $ratingFactory;
        $this->ratingOptionVoteFactory = $ratingOptionVoteFactory;
    }

    /**
     * @return \Magento\Framework\App\ResponseInterface|Redirect|\Magento\Framework\Controller\ResultInterface|void
     * @throws \Exception
     */
    public function execute()
    {
        $params = $this->getRequest()->getPostValue();

        /** @var Redirect $resultRedirect */
        $resultRedirect = $this->resultRedirectFactory->create();
        try {
            $files = $this->request->getFiles("review_images");
            $reviewId = $params['review_id'];
            if ($reviewId) {
                if (array_key_exists('replace-image', $params) && $params['replace-image']) {
                    $this->imagesRepository->deleteByReviewId($reviewId);
                }
                if ($files) {
                    foreach ($files as $file) {
                        if (UPLOAD_ERR_OK == $file['error']) {
                            $this->uploadImage($file, $reviewId);
                        }
                    }
                }
                $review = $this->reviewFactory->create()->load($reviewId);
                if (!$review->getId()) {
                    $this->messageManager->addErrorMessage(__('The review was removed by another user or does not exist.'));
                } else {
                    $review->addData($params)->save();
                    $arrRatingId = $this->getRequest()->getParam('ratings', []);
                    foreach ($arrRatingId as $ratingId => $optionId) {
                        $this->ratingOptionVoteFactory->create()->load($ratingId)->delete();
                        $this->ratingFactory->create()
                            ->setRatingId($params['rating-id'])
                            ->setReviewId($review->getId())
                            ->addOptionVote($optionId, $review->getEntityPkValue());
                    }
                    $review->aggregate();
                }
            }
            $this->messageManager->addSuccessMessage(
                __("Đánh giá của bạn với sản phầm '%1' đã được cập nhật!", $params['product-name'])
            );
        } catch (LocalizedException $e) {
            $this->messageManager->addNoticeMessage($e->getMessage());
        }
        return $resultRedirect->setPath('review/customer/');
    }

    public function uploadImage($file, $reviewId)
    {
        try {
            $result = $this->imageUploader->execute($file);
            $this->saveImage($result, $reviewId);
        } catch (\Exception $e) {
//            $this->messageManager->addErrorMessage(__('An error occurred while uploading the image.'));
//            throw new LocalizedException(__($e->getMessage()));
        }

        return $this;
    }

    private function saveImage($result, $reviewId)
    {
        /** @var \Sway\AdvancedReview\Model\Images $model */
        $model = $this->imagesFactory->create();
        $model->setReviewId($reviewId);
        $model->setPath($result['file']);
        $this->imagesRepository->save($model);
    }
}
