<?php
declare(strict_types=1);

namespace Sway\AdvancedReview\Model\Api;

use Magento\Framework\Api\Data\ImageContentInterface;
use Magento\Framework\Api\ImageContent;
use Magento\Framework\Api\ImageContentFactory;
use Magento\Framework\Api\ImageContentValidator;
use Magento\Framework\App\Filesystem\DirectoryList;
use Magento\Framework\Exception\FileSystemException;
use Magento\Framework\Exception\InputException;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\File\Uploader;
use Magento\Framework\File\UploaderFactory;
use Magento\Framework\Filesystem;
use Magento\Framework\Filesystem\Io\File;
use Magento\Framework\Image\AdapterFactory;
use Magento\Review\Model\Rating\Option\VoteFactory;
use Magento\Review\Model\RatingFactory;
use Magento\Review\Model\ResourceModel\Review;
use Magento\Review\Model\ReviewFactory;
use Magento\Store\Model\StoreManagerInterface;
use Sway\AdvancedReview\Api\Data\ReviewInterface;
use Sway\AdvancedReview\Helper\Config;
use Sway\AdvancedReview\Helper\ImageHelper;
use Sway\AdvancedReview\Model\ImagesFactory;
use Magento\Framework\Filesystem\Io\File as IoFile;
use Sway\AdvancedReview\Model\ResourceModel\Images\CollectionFactory as ReviewImageCollection;

/**
 * Class Sway\AdvancedReview\Model\ReviewRepository
 */
class ReviewManagement implements \Sway\AdvancedReview\Api\ReviewManagementInterface
{
    /**
     * @var \Magento\Review\Model\ResourceModel\Review
     */
    private $resource;

    /**
     * @var \Magento\Store\Model\StoreManagerInterface
     */
    private $storeManager;

    /**
     * @var \Magento\Framework\Api\ImageContentValidator
     */
    private $imageContentValidator;

    /**
     * @var \Magento\Framework\Filesystem
     */
    private $filesystem;

    /**
     * @var \Magento\Framework\Image\AdapterFactory
     */
    private $imageAdapterFactory;

    /**
     * @var Filesystem\Io\File
     */
    private $fileManager;

    /**
     * @var \Sway\AdvancedReview\Model\ImagesFactory
     */
    private $imagesFactory;

    /**
     * @var ImageHelper
     */
    private $imageHelper;

    /**
     * @var \Sway\AdvancedReview\Helper\Config
     */
    private $config;

    /**
     * @var \Magento\Review\Model\RatingFactory
     */
    private $ratingFactory;

    /**
     * @var \Magento\Review\Model\Rating\Option\VoteFactory
     */
    private $voteFactory;

    /**
     * @var \Magento\Review\Model\ReviewFactory
     */
    private $reviewFactory;

    protected $reviewCollectionFactory;
    private IoFile $io;

    protected $reviewImageCollection;

    /**
     * @param ReviewFactory $reviewFactory
     * @param VoteFactory $voteFactory
     * @param Review $resource
     * @param StoreManagerInterface $storeManager
     * @param ImageContentValidator $imageContentValidator
     * @param Filesystem $filesystem
     * @param AdapterFactory $imageAdapterFactory
     * @param File $fileManager
     * @param ImagesFactory $imagesFactory
     * @param ImageHelper $imageHelper
     * @param Config $config
     * @param RatingFactory $ratingFactory
     */
    public function __construct(
        \Magento\Review\Model\ReviewFactory $reviewFactory,
        \Magento\Review\Model\Rating\Option\VoteFactory $voteFactory,
        \Magento\Review\Model\ResourceModel\Review $resource,
        \Magento\Store\Model\StoreManagerInterface $storeManager,
        \Magento\Framework\Api\ImageContentValidator $imageContentValidator,
        \Magento\Framework\Filesystem $filesystem,
        \Magento\Framework\Image\AdapterFactory $imageAdapterFactory,
        \Magento\Framework\Filesystem\Io\File $fileManager,
        \Sway\AdvancedReview\Model\ImagesFactory $imagesFactory,
        \Sway\AdvancedReview\Helper\ImageHelper $imageHelper,
        \Sway\AdvancedReview\Helper\Config $config,
        \Magento\Review\Model\RatingFactory $ratingFactory,
        \Magento\Review\Model\ResourceModel\Review\Product\CollectionFactory $reviewCollectionFactory,
        IoFile              $io,
        ReviewImageCollection $reviewImageCollection

    ) {
        $this->reviewFactory = $reviewFactory;
        $this->voteFactory = $voteFactory;
        $this->resource = $resource;
        $this->storeManager = $storeManager;
        $this->imageContentValidator = $imageContentValidator;
        $this->filesystem = $filesystem;
        $this->imageAdapterFactory = $imageAdapterFactory;
        $this->fileManager = $fileManager;
        $this->imagesFactory = $imagesFactory;
        $this->imageHelper = $imageHelper;
        $this->config = $config;
        $this->io = $io;
        $this->ratingFactory = $ratingFactory;
        $this->ratingFactory = $ratingFactory;
        $this->reviewCollectionFactory = $reviewCollectionFactory;
        $this->reviewImageCollection = $reviewImageCollection;
    }

    /**
     * @param  ReviewInterface $review
     * @param  string|int $customerId
     * @param  ImageContentInterface[] $images
     * @return ReviewInterface
     * @throws LocalizedException
     * @throws FileSystemException
     * @throws InputException
     * @throws NoSuchEntityException
     */
    public function save(ReviewInterface $review, $customerId, $images)
    {
        if ($review->getId()) {
            $model = $this->reviewFactory->create();
            $this->resource->load($model, $review->getId());
            if ((int)$model->getCustomerId() !== (int)$customerId || $model->isApproved()) {
                throw new LocalizedException(__('The review was removed by another user or does not exist.'));
            }
        }

        /** @var \Magento\Review\Model\Review $review */
        $review->setEntityPkValue((int) $review->getProductId())
            ->setEntityId($review->getEntityIdByCode(\Magento\Review\Model\Review::ENTITY_PRODUCT_CODE))
            ->setStatusId(\Magento\Review\Model\Review::STATUS_PENDING)
            ->setStoreId($this->storeManager->getStore()->getId())
            ->setStores([$this->storeManager->getStore()->getId()])
            ->setCustomerId($customerId);

        $this->resource->save($review);
        $ratings = $review->getRatings() ?: [];
        $votes = $this->voteFactory->create()
            ->getResourceCollection()
            ->setReviewFilter($review->getId())
            ->addOptionInfo()
            ->load()
            ->addRatingOptions();
        foreach ($ratings as $rating) {
            if ($vote = $votes->getItemByColumnValue('rating_id', $rating->getRatingId())) {
                $this->ratingFactory->create()
                    ->setVoteId($vote->getId())
                    ->setReviewId($review->getId())
                    ->updateOptionVote($rating->getOptionId());
            } else {
                $this->ratingFactory->create()
                    ->setRatingId($rating->getRatingId())
                    ->setReviewId($review->getId())
                    ->addOptionVote($rating->getOptionId(), $review->getProductId());
            }
        }
        $review->aggregate();

        if (count($images) && $images[0]) {
            $this->saveReviewImage($review, $images[0]);
        } else {
            $imageModel = $this->imagesFactory->create()->load($review->getId(), 'review_id');
            if ($imageModel->getPath()) {
                $review->setImageUrl($this->imageHelper->getFullPath($imageModel->getPath()));
                $review->setSmallImageUrl($this->imageHelper->resize($imageModel->getPath()));
            }
        }

        return $review;
    }

    /**
     * @param  $review
     * @param  $imageContent
     * @return void
     * @throws FileSystemException
     * @throws InputException
     * @throws LocalizedException
     * @throws NoSuchEntityException
     */
    protected function saveReviewImage($review, $imageContent)
    {
        $imgData = $imageContent->getBase64EncodedData();
        $imgData = str_replace(' ', '+', $imgData);
        $imgData = substr($imgData, strpos($imgData, ",") + 1);
        $imageContent->setBase64EncodedData($imgData);
        $decodedImage = base64_decode($imgData);

        $imageProperties = getimagesizefromstring($decodedImage);
        if (!$imageProperties) {
            throw new LocalizedException(__('Unable to get properties from image.'));
        }

        if ($this->imageContentValidator->isValid($imageContent)) {
            $mediaDirWrite = $this->filesystem->getDirectoryWrite(DirectoryList::MEDIA);
            $path = Uploader::getDispersionPath($imageContent->getName());
            $directory = $mediaDirWrite->getAbsolutePath(ImageHelper::IMAGE_PATH);
            $imagePath = $path . '/' . $imageContent->getName();
            $mediaDirWrite->create($directory);
            $fileAbsolutePath = $directory . $imagePath;
            $counter = 1;
            while ($this->fileManager->fileExists($fileAbsolutePath)) {
                $imagePathArray = explode('.', $imageContent->getName());
                $imagePathArray[0] .= '_' . $counter++;
                $imagePath = $path . '/' . implode('.', $imagePathArray);
                $fileAbsolutePath = $directory . $imagePath;
            }
            $this->io->mkdir($directory.$path, 0775);
            $mediaDirWrite->getDriver()->filePutContents($fileAbsolutePath, $decodedImage);
            $imageFactory = $this->imageAdapterFactory->create();
            $imageFactory->open($fileAbsolutePath);
            $imageModel = $this->imagesFactory->create()->load($review->getId(), 'review_id');
            if (!$imageModel->getId()) {
                $imageModel->setReviewId($review->getId());
            }

            $smallImageWidth = $this->config->getReviewImageWidth();
            $smallImageAbsolutePath = $directory . '/resized/' . $smallImageWidth . $imagePath;
            $imageFactory = $this->imageAdapterFactory->create();
            $imageFactory->open($fileAbsolutePath);
            $imageFactory->resize($smallImageWidth);
            $imageFactory->save($smallImageAbsolutePath);

            $imageModel->setPath($imagePath)->save();
            $review->setImageUrl($this->imageHelper->getFullPath($imagePath));
            $review->setSmallImageUrl($this->imageHelper->resize($imagePath));

        }

        return $review;
    }

    /**
     * @param  string|int $customerId
     * @return array
     */
    public function listReviewed($customerId)
    {
        $reviews = $this->reviewCollectionFactory->create();
        $reviews
            ->addFieldToSelect('*')
            ->addCustomerFilter($customerId)
            ->setDateOrder();
        $reviews->load()->addReviewSummary();

        $result = [];

        foreach($reviews as $review) {
            if ($review->getStatusId() == 1) {
                continue;
            }

            $reviewData = $review->toArray();
            $reviewData['percent'] = null;
            $reviewData['image_url'] = [];
            $images = $this->reviewImageCollection->create()
                ->addFieldToSelect('*')
                ->addFieldToFilter('review_id', $review->getReviewId());

            foreach ($images as $image) {
                $reviewData['image_url'][] = $this->imageHelper->getFullPath($image->getPath());
            }
            

            if ($review->getSum()) {
                $reviewData['percent'] = (int)$review->getSum() / (int)$review->getCount();
            }

            $result[] = $reviewData;
        }

        return $result;
    }
}
