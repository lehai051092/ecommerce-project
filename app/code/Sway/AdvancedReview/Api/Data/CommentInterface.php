<?php

namespace Sway\AdvancedReview\Api\Data;

interface CommentInterface
{
    public const TABLE = 'Sway_advanced_review_comments';
    /**#@+
     * Constants defined for keys of data array
     */
    public const ID = 'id';
    public const REVIEW_ID = 'review_id';
    public const STORE_ID = 'store_id';
    public const STATUS = 'status';
    public const CUSTOMER_ID = 'customer_id';
    public const MESSAGE = 'message';
    public const NICKNAME = 'nickname';
    public const EMAIL = 'email';
    public const SESSION_ID = 'session_id';
    public const CREATED_AT = 'created_at';
    public const UPDATED_AT = 'updated_at';
    /**#@-*/

    /**
     * @return int
     */
    public function getId();

    /**
     * @param int $id
     *
     * @return \Sway\AdvancedReview\Api\Data\CommentInterface
     */
    public function setId($id);

    /**
     * @return int
     */
    public function getReviewId();

    /**
     * @param int $reviewId
     *
     * @return \Sway\AdvancedReview\Api\Data\CommentInterface
     */
    public function setReviewId($reviewId);

    /**
     * @return int
     */
    public function getStoreId();

    /**
     * @param int $storeId
     *
     * @return \Sway\AdvancedReview\Api\Data\CommentInterface
     */
    public function setStoreId($storeId);

    /**
     * @return int
     */
    public function getStatus();

    /**
     * @param int $status
     *
     * @return \Sway\AdvancedReview\Api\Data\CommentInterface
     */
    public function setStatus($status);

    /**
     * @return int|null
     */
    public function getCustomerId();

    /**
     * @param int|null $customerId
     *
     * @return \Sway\AdvancedReview\Api\Data\CommentInterface
     */
    public function setCustomerId($customerId);

    /**
     * @return string|null
     */
    public function getMessage();

    /**
     * @param string|null $message
     *
     * @return \Sway\AdvancedReview\Api\Data\CommentInterface
     */
    public function setMessage($message);

    /**
     * @return string|null
     */
    public function getNickname();

    /**
     * @param string|null $nickname
     *
     * @return \Sway\AdvancedReview\Api\Data\CommentInterface
     */
    public function setNickname($nickname);

    /**
     * @return string|null
     */
    public function getEmail();

    /**
     * @param string|null $email
     *
     * @return \Sway\AdvancedReview\Api\Data\CommentInterface
     */
    public function setEmail($email);

    /**
     * @return string|null
     */
    public function getSessionId();

    /**
     * @param string|null $sessionId
     *
     * @return \Sway\AdvancedReview\Api\Data\CommentInterface
     */
    public function setSessionId($sessionId);

    /**
     * @return string
     */
    public function getCreatedAt();

    /**
     * @param string $createdAt
     *
     * @return \Sway\AdvancedReview\Api\Data\CommentInterface
     */
    public function setCreatedAt($createdAt);

    /**
     * @return string
     */
    public function getUpdatedAt();

    /**
     * @param string $updatedAt
     *
     * @return \Sway\AdvancedReview\Api\Data\CommentInterface
     */
    public function setUpdatedAt($updatedAt);
}
