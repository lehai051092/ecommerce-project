<?php

namespace Sway\Checkout\Const;

class OrderStatus
{
    public const ORDER_STATUS_CUSTOM = [
        "need_confirm" => "Đã đóng gói",
        "delivering" => "Đang giao hàng",
        "successful_delivery" => "Đã giao hàng",
        "waiting_delivery"=>"Chờ lấy hàng"
    ];
    public const STATES_PROCESSING = 'processing';
    public const STATES_COMPLETE = 'complete';
    public const STATUS_PROCESSING = 'processing';
    public const STATUS_DELIVERING = 'delivering';
    public const STATUS_NEED_CONFIRM = 'need_confirm';
    public const STATUS_SUCCESSFUL_DELIVERY = 'successful_delivery';
}
