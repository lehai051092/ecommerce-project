<?php

namespace Sway\OrderComments\Api\Data;

interface PaymentExtensionInterface
{
    /**
     * Get comments
     *
     * @return string|null
     */
    public function getComments();

    /**
     * Set comments
     *
     * @param string $comments
     * @return $this
     */
    public function setComments($comments);

}
