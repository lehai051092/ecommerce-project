<?php
declare(strict_types=1);

namespace Sway\VietnamLocation\Helper;

use Magento\Framework\App\Helper\AbstractHelper;

class data extends AbstractHelper
{
    /**
     * @param string $str
     * @param string $delimiter
     * @return string
     */
    public function createSlug(string $str, string $delimiter = '_'): string
    {
        return strtolower(
            trim(
                preg_replace(
                    '/[\s-]+/', $delimiter,
                    preg_replace(
                        '/[^A-Za-z0-9-]+/',
                        $delimiter,
                        preg_replace(
                            '/[&]/',
                            'and',
                            preg_replace(
                                '/[\']/',
                                '',
                                iconv(
                                    'UTF-8',
                                    'ASCII//TRANSLIT',
                                    $str
                                )
                            )
                        )
                    )
                ),
                $delimiter
            )
        );
    }
}
