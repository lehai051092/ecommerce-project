<?php
/**
 * Copyright ©  All rights reserved.
 * See COPYING.txt for license details.
 */
declare(strict_types=1);

namespace Sway\AdminActionLog\Api\Data;

interface LogInterface
{

    const UPDATED_AT = 'updated_at';
    const NAME = 'name';
    const ACTION = 'action';
    const LOG_ID = 'log_id';
    const DETAIL = 'detail';
    const CREATED_AT = 'created_at';

    /**
     * Get log_id
     * @return string|null
     */
    public function getLogId();

    /**
     * Set log_id
     * @param string $logId
     * @return \Sway\AdminActionLog\Log\Api\Data\LogInterface
     */
    public function setLogId($logId);

    /**
     * Get name
     * @return string|null
     */
    public function getName();

    /**
     * Set name
     * @param string $name
     * @return \Sway\AdminActionLog\Log\Api\Data\LogInterface
     */
    public function setName($name);

    /**
     * Get action
     * @return string|null
     */
    public function getAction();

    /**
     * Set action
     * @param string $action
     * @return \Sway\AdminActionLog\Log\Api\Data\LogInterface
     */
    public function setAction($action);

    /**
     * Get detail
     * @return string|null
     */
    public function getDetail();

    /**
     * Set detail
     * @param string $detail
     * @return \Sway\AdminActionLog\Log\Api\Data\LogInterface
     */
    public function setDetail($detail);

    /**
     * Get created_at
     * @return string|null
     */
    public function getCreatedAt();

    /**
     * Set created_at
     * @param string $createdAt
     * @return \Sway\AdminActionLog\Log\Api\Data\LogInterface
     */
    public function setCreatedAt($createdAt);

    /**
     * Get updated_at
     * @return string|null
     */
    public function getUpdatedAt();

    /**
     * Set updated_at
     * @param string $updatedAt
     * @return \Sway\AdminActionLog\Log\Api\Data\LogInterface
     */
    public function setUpdatedAt($updatedAt);
}

