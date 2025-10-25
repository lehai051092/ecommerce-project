<?php

namespace Sway\AdvancedReview\Api;

/**
 * Interface VoteRepositoryInterface
 * @api
 */
interface VoteRepositoryInterface
{
    /**
     * @param \Sway\AdvancedReview\Api\Data\VoteInterface $vote
     * @return \Sway\AdvancedReview\Api\Data\VoteInterface
     * @throws \Magento\Framework\Exception\CouldNotSaveException
     */
    public function save(\Sway\AdvancedReview\Api\Data\VoteInterface $vote);

    /**
     * @param int $voteId
     * @return \Sway\AdvancedReview\Api\Data\VoteInterface
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     */
    public function get($voteId);

    /**
     * @param $reviewId
     * @param $ip
     * @return \Sway\AdvancedReview\Model\Vote|\Magento\Framework\DataObject
     */
    public function getByIdAndIp($reviewId, $ip);

    /**
     * @param Data\VoteInterface $vote
     * @return mixed
     */
    public function delete(\Sway\AdvancedReview\Api\Data\VoteInterface $vote);

    /**
     * @param int $voteId
     *
     * @return boolean
     */
    public function deleteById($voteId);

    /**
     * @return \Sway\AdvancedReview\Model\Vote
     */
    public function getVoteModel();

    /**
     * @return array
     */
    public function getVoteIpKeys();
}
