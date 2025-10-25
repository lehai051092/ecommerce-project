<?php

namespace Sway\TicketForm\Api;

interface TicketManagementInterface
{
    /**
     * GET Listing ticket
     *
     * @param string $customerId
     *
     * @return mixed
     */
    public function list($customerId);

    /**
     * GET Listing topic
     *
     * @param string $customerId
     *
     * @return mixed
     */
    public function listTopic($customerId);

    /**
     * POST Create ticket
     * @param string $customerId
     *
     * @return array
     */
    public function create($customerId);

    /**
     * @param  \Magento\Framework\Api\Data\ImageContentInterface $image
     * @param  string $customerId
     * @param  string $ticketId
     * @return array
     */
    public function uploadImageTicket(\Magento\Framework\Api\Data\ImageContentInterface $image, $customerId, $ticketId);

    /**
     * @param string $customerId
     * @param string $ticketId
     * @return array
     */
    public function updateTicket($customerId, $ticketId);

    /**
     * POST Answer the ticket
     *
     * @param string $ticketId
     * @return boolean
     */
    public function answer($ticketId);

    /**
     * POST Close the ticket
     *
     * @param string $ticketId
     * @return boolean
     */
    public function close($ticketId);
}
