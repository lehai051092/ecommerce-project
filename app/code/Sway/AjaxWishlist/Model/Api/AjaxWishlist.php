<?php

namespace Sway\AjaxWishlist\Model\Api;

use Exception;
use Magento\Catalog\Api\ProductRepositoryInterface;
use Magento\Customer\Model\Session;
use Magento\Framework\App\Action\Context;
use Magento\Framework\Event\ManagerInterface;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\Exception\NotFoundException;
use Magento\Framework\Message\ManagerInterface as FrameworkManagerInterface;
use Magento\Wishlist\Controller\WishlistProviderInterface;
use Magento\Wishlist\Model\ItemFactory;
use Magento\Wishlist\Model\ResourceModel\Item as ResourceItem;
use Magento\Wishlist\Model\ResourceModel\Wishlist;
use Magento\Wishlist\Model\Wishlist as wishlistItem;

class AjaxWishlist
{
    /**
     * @var Session
     */
    protected $session;
    /**
     * @var wishlistItem
     */
    protected $wishlistItem;
    /**
     * @var ProductRepositoryInterface
     */
    protected $productRepository;
    /**
     * @var WishlistProviderInterface
     */
    protected $wishlistProvider;
    /**
     * @var ItemFactory
     */
    protected $itemFactory;
    /**
     * @var ResourceItem
     */
    protected $resourceItem;
    /**
     * @var ManagerInterface
     */
    protected $eventManager;
    /**
     * @var FrameworkManagerInterface
     */
    protected $messageManager;
    /**
     * @var Wishlist
     */
    protected $wishlistResource;

    /**
     * @param Context $context
     * @param ProductRepositoryInterface $productRepository
     * @param WishlistProviderInterface $wishlistProvider
     * @param wishlistItem $wishlistItem
     * @param ItemFactory $itemFactory
     * @param ResourceItem $resourceItem
     * @param Wishlist $wishlistResource
     * @param Session $session
     */
    public function __construct(
        Context                    $context,
        ProductRepositoryInterface $productRepository,
        WishlistProviderInterface  $wishlistProvider,
        wishlistItem               $wishlistItem,
        ItemFactory                $itemFactory,
        ResourceItem               $resourceItem,
        Wishlist                   $wishlistResource,
        Session                    $session
    ) {
        $this->productRepository = $productRepository;
        $this->wishlistProvider = $wishlistProvider;
        $this->wishlistItem = $wishlistItem;
        $this->itemFactory = $itemFactory;
        $this->resourceItem = $resourceItem;
        $this->eventManager = $context->getEventManager();
        $this->messageManager = $context->getMessageManager();
        $this->session = $session;
        $this->wishlistResource = $wishlistResource;
    }

    /**
     * To Wishlist action
     *
     * @param int $productId
     * @return bool
     * @throws NoSuchEntityException
     * @throws NotFoundException
     */
    public function wishlistAction($productId)
    {
        $customerId = $this->session->getCustomerId(); //If not logged in customer return error message
        if (isset($customerId) && $customerId != 'null') {
            $wishlistCollection = $this->wishlistItem->loadByCustomerId($customerId)->getItemCollection();
            $itemId = null;

            if (count($wishlistCollection)) {
                foreach ($wishlistCollection as $item) {
                    if ($item->getProduct()->getId() == $productId) {
                        $itemId = $item->getWishlistItemId();
                    }
                }
            }
            $itemId == null ? $this->addToWishlist($productId) : $this->removeToWishlist($itemId);
            return true;
        }
        return false;
    }

    /**
     * AddToWishlist by productId
     *
     * @param int $productId
     * @return bool
     */
    public function addToWishlist($productId)
    {
        $wishlist = $this->wishlistProvider->getWishlist();
        $productId = isset($productId) ? (int)$productId : null;

        try {
            $product = $this->productRepository->getById($productId);
        } catch (NoSuchEntityException $e) {
            $product = null;
        }

        try {
            $result = $wishlist->addNewItem($product);
            if (is_string($result)) {
                throw new LocalizedException(__($result));
            }
            if ($wishlist->isObjectNew()) {
                $this->wishlistResource->save($wishlist);
            }
            $this->eventManager->dispatch(
                'wishlist_add_product',
                ['wishlist' => $wishlist, 'product' => $product, 'item' => $result]
            );
            $this->messageManager->addComplexSuccessMessage(
                'addProductSuccessMessage',
                [
                    'product_name' => $product->getName()

                ]
            );
        } catch (LocalizedException $e) {
            $this->messageManager->addErrorMessage(
                __('We can\'t add the item to Wish List right now: %1.', $e->getMessage())
            );
        } catch (Exception $e) {
            $this->messageManager->addExceptionMessage(
                $e,
                __('We can\'t add the item to Wish List right now.')
            );
        }
        return true;
    }

    /**
     *  RemoveToWishlist by itemId
     *
     * @param int $itemId
     * @return bool
     * @throws NotFoundException
     */
    public function removeToWishlist($itemId)
    {
        $itemModel = $this->itemFactory->create();
        $this->resourceItem->load($itemModel, $itemId);
        if (!$itemModel->getId()) {
            throw new NotFoundException(__('Page not found.'));
        }
        $wishlist = $this->wishlistProvider->getWishlist($itemModel->getWishlistId());
        if (!$wishlist) {
            throw new NotFoundException(__('Page not found.'));
        }
        try {
            $this->resourceItem->delete($itemModel);
            $this->wishlistResource->save($wishlist);
            $productName = $this->productRepository->getById($itemModel->getProductId())->getName();
            $this->messageManager->addComplexSuccessMessage(
                'removeWishlistItemSuccessMessage',
                [
                    'product_name' => $productName,
                ]
            );
        } catch (LocalizedException $e) {
            $this->messageManager->addErrorMessage(
                __('We can\'t delete the item from Wish List right now because of an error: %1.', $e->getMessage())
            );
        } catch (Exception $e) {
            $this->messageManager->addErrorMessage(__('We can\'t delete the item from the Wish List right now.'));
        }
        return true;
    }
}
