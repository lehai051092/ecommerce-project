<?php
declare(strict_types=1);

namespace Sway\Catalog\Model\Rest;

use Exception;
use Magento\Framework\App\ResourceConnection;
use Magento\Framework\DB\Adapter\AdapterInterface;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\HTTP\Client\CurlFactory;
use Magento\Framework\Setup\SampleData\Context as SampleDataContext;
use Sway\VietnamLocation\Model\VietnamLocationFactory;

class VietnamProvinces
{
    /**
     * @var CurlFactory
     */
    private $curlFactory;

    /**
     * @var \Magento\Framework\Setup\SampleData\FixtureManager
     */
    private $fixtureManager;

    /**
     * @var \Magento\Framework\File\Csv
     */
    private $csvReader;

    /**
     * @var Location
     */
    private $locationFactory;

    /**
     * @var ResourceConnection
     */
    private $resourceConnection;

    /**
     * VietnamProvinces constructor.
     * @param CurlFactory $curlFactory
     * @param SampleDataContext $sampleDataContext
     * @param LocationFactory $locationFactory
     * @param ResourceConnection $resourceConnection
     */
    public function __construct(
        CurlFactory $curlFactory,
        SampleDataContext $sampleDataContext,
        VietnamLocationFactory $locationFactory,
        ResourceConnection $resourceConnection
    ) {
        $this->curlFactory = $curlFactory;
        $this->fixtureManager = $sampleDataContext->getFixtureManager();
        $this->csvReader = $sampleDataContext->getCsvReader();
        $this->locationFactory = $locationFactory;
        $this->resourceConnection = $resourceConnection;
    }

    /**
     * @param array $fixtures
     * @throws LocalizedException
     * @throws Exception
     */
    public function installRootLocation(array $fixtures)
    {
        $rootLocationData = $this->readCsv($fixtures);
        if (count($rootLocationData) > 0) {
            foreach ($rootLocationData as $data) {
                $this->saveLocation($data);
            }
        }
    }

    public function apply()
    {
        $this->installRootLocation(['Sway_Catalog::fixtures/root_location.csv']);
        $this->installVietnamProvincesSampleData();
        $this->updateParentIdLocation(['Sway_Catalog::fixtures/update_provinces_location.csv']);
        return $this;
    }


    /**
     * @throws \JsonException
     * @throws Exception
     */
    public function installVietnamProvincesSampleData()
    {
        $vietnamProvincesData = json_decode($this->getVietnamProvincesData(), true, 512, JSON_THROW_ON_ERROR);

        if (count($vietnamProvincesData) > 0) {
            foreach ($vietnamProvincesData as $province) {
                $provinceData = [];
                $provinceData['parent_id'] = 0;
                $provinceData['code'] = $province['code'];
                $provinceData['name'] = $province['name'];
                $provinceData['type'] = "province";
                $provinceData['codename'] = $province['codename'];
                $provinceData['province_code'] = !empty($province['province_code']) ? $province['province_code'] : '';
                $this->saveLocation($provinceData);

                if (count($province['districts']) > 0) {
                    foreach ($province['districts'] as $district) {
                        $districtData = [];
                        $districtData['parent_id'] = 0;
                        $districtData['code'] = $district['code'];
                        $districtData['name'] = $district['name'];
                        $districtData['type'] = "district";
                        $districtData['codename'] = $district['codename'];
                        $districtData['province_code'] = (!empty($district['province_code'])) ? $district['province_code'] : $province['code'];
                        $this->saveLocation($districtData);
                        if (count($district['wards']) > 0) {
                            foreach ($district['wards'] as $ward) {
                                $wardData = [];
                                $wardData['parent_id'] = 0;
                                $wardData['code'] = $ward['code'];
                                $wardData['type'] = 'ward';
                                $wardData['name'] = $ward['name'];
                                $wardData['codename'] = $ward['codename'];
                                $wardData['province_code'] = (!empty($ward['province_code'])) ? $ward['province_code'] : $province['code'];
                                $wardData['district_code'] = $district['code'];
                                $this->saveLocation($wardData);
                            }
                        }
                    }

                }
            }
        }
    }

    /**
     * @param array $fixtures
     * @throws Exception
     */
    public function updateParentIdLocation(array $fixtures)
    {
        $this->updateParentIdProvincesLocation($fixtures);
        $this->updateParentIdDistrictsLocation();
        $this->updateParentIdWardsLocation();
    }

    private function updateParentIdDistrictsLocation()
    {
        $tableName = $this->getNameTable();
        $districtsLocationQuery = "SELECT * FROM $tableName WHERE province_code > '0' and type='district'"  ;
        $districtsLocationData = $this->getConnection()->fetchAll($districtsLocationQuery);

        if (count($districtsLocationData) > 0) {
            foreach ($districtsLocationData as $district) {
                $districtCodename = $district['codename'];
                $districtProvinceCode = $district['province_code'];
                $provinceParentQuery = "SELECT * FROM $tableName WHERE code = '$districtProvinceCode' AND province_code = '0' and type='province'";
                $province = $this->getConnection()->fetchAll($provinceParentQuery)[0];
                $provinceId = $province['vietnamlocation_id'];
                $provinceCode = $province['code'];
                $regionCode = $province['parent_id'];
                $updateParentIdQuery = "UPDATE $tableName SET parent_id = '$provinceId',region_code = '$regionCode',province_code = '$provinceCode' WHERE codename = '$districtCodename' AND province_code = '$provinceCode'";
                $this->getConnection()->query($updateParentIdQuery);
            }
        }
    }
    private function updateParentIdWardsLocation()
    {
        $tableName = $this->getNameTable();
        $wardsLocationQuery = "SELECT * FROM $tableName WHERE district_code > '0' and type='ward'"  ;
        $wardsLocationData = $this->getConnection()->fetchAll($wardsLocationQuery);

        if (count($wardsLocationData) > 0) {
            foreach ($wardsLocationData as $ward) {
                $wardCodename = $ward['codename'];
                $wardProvinceCode = $ward['district_code'];
                $provinceParentQuery = "SELECT * FROM $tableName WHERE code = '$wardProvinceCode' AND district_code = '0' AND type='district'";
                $district = $this->getConnection()->fetchAll($provinceParentQuery)[0];
                $districtId = $district['vietnamlocation_id'];
                $districtCode = $district['code'];
                $regionCode = $district['region_code'];
                $updateParentIdQuery = "UPDATE $tableName SET parent_id = '$districtId',region_code = '$regionCode',district_code = '$districtCode' WHERE codename = '$wardCodename' AND district_code = '$districtCode'";
                $this->getConnection()->query($updateParentIdQuery);
            }
        }
    }

    /**
     * @param array $fixtures
     * @return void
     * @throws LocalizedException
     */
    private function updateParentIdProvincesLocation(array $fixtures)
    {
        $updateData = $this->readCsv($fixtures);
        $tableName = $this->getNameTable();
        if (count($updateData) > 0) {
            foreach ($updateData as $data) {
                $regionCodename = $data['region_codename'];
                $provinceCodename = $data['codename'];
                $queryRegionLocation = "SELECT * FROM $tableName WHERE codename = '$regionCodename'";
                $region = $this->getConnection()->fetchAll($queryRegionLocation)[0];
                $regionId = $region['vietnamlocation_id'];
                $queryProvinceLocation = "UPDATE $tableName SET parent_id = '$regionId' , region_code = '$regionId' WHERE codename = '$provinceCodename'";
                $this->getConnection()->query($queryProvinceLocation);
            }
        }
    }

    /**
     * @return string
     */
    private function getNameTable()
    {
        return $this->resourceConnection->getTableName('sway_vietnam_location');
    }

    /**
     * @return AdapterInterface
     */
    private function getConnection()
    {
        return $this->resourceConnection->getConnection();
    }

    /**
     * @param array $fixtures
     * @return array
     * @throws LocalizedException
     */
    private function readCsv(array $fixtures)
    {
        $result = [];

        foreach ($fixtures as $fileName) {
            $fileName = $this->fixtureManager->getFixture($fileName);
            if (!file_exists($fileName)) {
                continue;
            }

            $rows = $this->csvReader->getData($fileName);
            $header = array_shift($rows);
            foreach ($rows as $row) {
                $data = [];
                foreach ($row as $key => $value) {
                    $data[$header[$key]] = $value;
                }
                $result[] = $data;
            }
        }

        return $result;
    }

    /**
     * @return string
     */
    private function getVietnamProvincesData()
    {
        $curl = $this->curlFactory->create();
        $url = 'https://provinces.open-api.vn/api/?depth=3';

        $curl->addHeader("Content-Type", "application/json");
        $curl->get($url);

        return $curl->getBody();
    }

    /**
     * @param $data
     * @throws Exception
     */
    private function saveLocation($data)
    {
        $location = $this->locationFactory->create();
        $location->setData('parent_id', (!empty($data['parent_id'])) ? (int)$data['parent_id'] : '');
        $location->setData('code', (!empty($data['code'])) ? (int)$data['code'] : '');
        $location->setData('name', (!empty($data['name'])) ? $data['name'] : '');
        $location->setData('type', (!empty($data['type'])) ? $data['type'] : '');
        $location->setData('codename', (!empty($data['codename'])) ? $data['codename'] : '');
        $location->setData('region_code ', (!empty($data['region_code'])) ? $data['region_code'] : '');
        $location->setData('province_code', (!empty($data['province_code'])) ? (int)$data['province_code'] : '');
        $location->setData('district_code', (!empty($data['district_code'])) ? (int)$data['district_code'] : '');
        $location->save();
    }
}
