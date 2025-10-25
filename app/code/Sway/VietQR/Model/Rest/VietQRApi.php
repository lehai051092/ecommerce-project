<?php
declare(strict_types=1);

namespace Sway\VietQR\Model\Rest;

use Exception;
use Magento\Framework\HTTP\Client\Curl;

class VietQRApi
{
    /**
     * @var Curl
     */
    protected $curl;

    /**
     * @var \Sway\VietQR\Helper\VietQRApi
     */
    protected $vietQRApi;
    /**
     * @var \Sway\VietQR\Helper\SepayConfig
     */
    protected $sepayConfig;

    /**
     * @param Curl $curl
     * @param \Sway\VietQR\Helper\VietQRApi $vietQRApi
     * @param \Sway\VietQR\Helper\SepayConfig $sepayConfig
     */
    public function __construct(
        Curl $curl,
        \Sway\VietQR\Helper\VietQRApi $vietQRApi,
        \Sway\VietQR\Helper\SepayConfig $sepayConfig
    ) {
        $this->curl = $curl;
        $this->vietQRApi = $vietQRApi;
        $this->sepayConfig = $sepayConfig;
    }

    /**
     * @throws Exception
     */
    public function getBanks()
    {
        if (!$this->vietQRApi->getApiUrl()) {
            throw new Exception('VietQR Missing API information!');
        }

        try {
            $apiUrl = $this->vietQRApi->getApiUrl() . '/banks';
            $this->curl->setOption(CURLOPT_SSL_VERIFYPEER, false);

            $this->curl->get($apiUrl);

            $statusCode = $this->curl->getStatus();
            $response = json_decode($this->curl->getBody());

            if ($statusCode === 200 && $response->code === '00') {
                return $response->data;
            }
        } catch (Exception $exception) {
            throw new Exception($exception->getMessage());
        }

        return null;
    }

    /**
     * @throws Exception
     */
    public function handleGenerateQRCode($requestBody)
    {
        if ($this->sepayConfig->getConfigQrCodeRenderFrom() =="vietQR") {
            if (
                !$this->vietQRApi->getApiUrl()
                || !$this->vietQRApi->getXClientId()
                || !$this->vietQRApi->getXApiKey()
                || !$this->vietQRApi->getAccountNo()
                || !$this->vietQRApi->getAccountName()
                || !$this->vietQRApi->getAcqId()
                || !$this->vietQRApi->getTemplate()
            ) {
                throw new Exception('VietQR Missing API information!');
            }
            try {
                $apiUrl = $this->vietQRApi->getApiUrl() . '/generate';
                $this->curl->addHeader('x-client-id', $this->vietQRApi->getXClientId());
                $this->curl->addHeader('x-api-key', $this->vietQRApi->getXApiKey());
                $this->curl->setOption(CURLOPT_SSL_VERIFYPEER, false);

                $this->curl->post($apiUrl, [
                    'accountNo' => $this->vietQRApi->getAccountNo(),
                    'accountName' => $this->vietQRApi->getAccountName(),
                    'acqId' => $this->vietQRApi->getAcqId(),
                    'amount' => $requestBody['amount'],
                    'addInfo' => $requestBody['addInfo'],
                    'format' => $this->vietQRApi->getFormat(),
                    'template' => $this->vietQRApi->getTemplate()
                ]);

                $statusCode = $this->curl->getStatus();
                $response = json_decode($this->curl->getBody());

                if ($statusCode === 200 && $response->code === '00' && $response->data) {
                    return $response->data->qrDataURL;
                }
            } catch (Exception $exception) {
                throw new Exception($exception->getMessage());
            }
        } elseif ($this->sepayConfig->getConfigQrCodeRenderFrom() =="sepay") {
            if (
                !$this->sepayConfig->getAccountNumber()
                || !$this->sepayConfig->getShortCodeBank()
                || !$this->sepayConfig->getAccountName()
                || !$this->sepayConfig->getTemplate()
            ) {
                throw new Exception('Sepay Missing information!');
            }
            try {
                $baseUrl = 'https://qr.sepay.vn/img';
                $params = http_build_query([
                    'bank' => $this->sepayConfig->getShortCodeBank(),
                    'acc' => $this->sepayConfig->getAccountNumber(),
                    'template' => $this->sepayConfig->getTemplate(),
                    'name' =>  $this->sepayConfig->getAccountName(),
                    'amount' => $requestBody['amount'],
                    'des' => $requestBody['addInfo']
                ]);
                return $baseUrl . '?' . $params;
            } catch (Exception $exception) {
                throw new Exception($exception->getMessage());
            }
        }
        return null;
    }
}
