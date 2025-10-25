<?php

namespace Sway\VietQR\Api;

interface VietQRInterface
{
    /**
     * Generate QR code
     * @param string[] $orderIds
     * @return int|null
     */
    public function generate($orderIds);

    /**
     * @return int|null
     */
    public function fallback();
}
