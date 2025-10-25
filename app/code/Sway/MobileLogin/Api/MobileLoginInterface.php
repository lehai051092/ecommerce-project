<?php
namespace Sway\MobileLogin\Api;

/**
 * Interface MobileLogininterface
 * Sway\MobileLogin\Api
 */
interface MobileLoginInterface
{
    /**
     * @param string $mobileEmail
     * @param string $password
     * @return string
     */
    public function getLogin($mobileEmail,$password);

}
