<?php

use Magento\Framework\App\Bootstrap;

require __DIR__ . '/../app/bootstrap.php';

$params = $_SERVER;

$bootstrap = Bootstrap::create(BP, $params);

$obj = $bootstrap->getObjectManager();

$state = $obj->get('Magento\Framework\App\State');
$state->setAreaCode('frontend');
ini_set('display_errors', 1);
echo "<pre>";
//$stock = $obj->get('Magento\CatalogInventory\Api\StockStateInterface');
$connect = $obj->get("Magento\Framework\App\ResourceConnection");
$products = $obj->get('Magento\Catalog\Model\ResourceModel\Product\CollectionFactory')->create()
    ->addFieldToSelect("*")
    ->load();
$data = [];
foreach ($products as $product) {
    if ($product->getSwayAllowShippingMethods() == null) {
        $data[$product->getId()] = [
            'attribute_id'=>165,
            'store_id'=> 0,
            'entity_id'=>$product->getId(),
            'value'=>"dove_express_delivery_shipping"
        ];
    }
}
$connection = $connect->getConnection();
$connection->insertOnDuplicate("catalog_product_entity_varchar", $data);
