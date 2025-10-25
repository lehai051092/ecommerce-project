<?php
declare(strict_types=1);

namespace Sway\PageBuilder\Model\Setup;

use Exception;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Filesystem\Io\File;
use Magento\Framework\Setup\SampleData\Context as SampleDataContext;
use Magento\Framework\Setup\SampleData\FixtureManager;
use Sway\PageBuilder\Model\IPV4Factory;

class IPV4Data
{
    /**
     * @var File
     */
    private File $file;

    /**
     * @var FixtureManager
     */
    private FixtureManager $fixtureManager;

    /**
     * @var IPV4Factory
     */
    private IPV4Factory $IPV4Factory;

    /**
     * IPV4Data constructor.
     * @param File $file
     * @param SampleDataContext $sampleDataContext
     * @param IPV4Factory $IPV4Factory
     */
    public function __construct(
        File $file,
        SampleDataContext $sampleDataContext,
        IPV4Factory $IPV4Factory
    ) {
        $this->fixtureManager = $sampleDataContext->getFixtureManager();
        $this->file = $file;
        $this->IPV4Factory = $IPV4Factory;
    }

    /**
     * @throws LocalizedException
     * @throws Exception
     */
    public function installVietnamIPV4Data()
    {
        for ($i = 0; $i <= 34; $i++) {
            $fixtures = ['Sway_PageBuilder::fixtures/' . $i . '-VN.json'];
            foreach ($fixtures as $fileName) {
                $fileName = $this->fixtureManager->getFixture($fileName);
                if (!file_exists($fileName)) {
                    continue;
                }

                $jsonData = $this->file->read($fileName);
                $jsonData = json_decode($jsonData, true);
                if (gettype($jsonData) === 'array' && count($jsonData) > 0) {
                    foreach ($jsonData as $item) {
                        $this->saveIPV4Data($item);
                    }
                }
            }
        }
    }

    /**
     * @param $item
     * @throws Exception
     */
    private function saveIPV4Data($item)
    {
        $ipv4 = $this->IPV4Factory->create();
        $ipv4->setCountryCode($item['country-code']);
        $ipv4->setStartRange($item['start-range']);
        $ipv4->setEndRange($item['end-range']);
        $ipv4->setPublicKey($item['public-key']);
        $ipv4->setCountryName($item['country-name']);
        $ipv4->setStateName($item['state-name']);
        $ipv4->setCityName($item['city-name']);
        $ipv4->setLat($item['lat']);
        $ipv4->setLong($item['long']);
        $ipv4->setZipCode($item['zip-code']);
        $ipv4->setTimezone($item['timezone']);
        $ipv4->save();
    }
}
