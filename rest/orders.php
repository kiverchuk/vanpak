<?php
header('Content-Type: application/json');
require_once($_SERVER['DOCUMENT_ROOT'] . "/config.php");

set_error_handler("myErrorHandler");

function myErrorHandler($errno, $errstr, $errfile, $errline) {
    $filed = "orders.log";
    $rez = date("Y-m-d H:i:s") . "\r\n".$errno." ".$errstr . "\r\n".$errline." ".$errfile. "\r\n";
    file_put_contents($filed, $rez, FILE_APPEND);
}

// Обработка фильтров
$filter = array();
if (isset($_REQUEST['CREATED_FROM'])) {
    $filter[] = "date >= '".mysql_escape_string($_REQUEST['CREATED_FROM'])."'";
}
if (isset($_REQUEST['CREATED_TO'])) {
    $filter[] = "date <= '".mysql_escape_string($_REQUEST['CREATED_TO'])."'";
}
if (isset($_REQUEST['STATUS_ID'])) {
    $filter[] = "status = '".mysql_escape_string($_REQUEST['STATUS_ID'])."'";
}
if (isset($_REQUEST['PAYED'])) {
    $filter[] = "payed = ".intval($_REQUEST['PAYED']);
}

if (isset($_REQUEST['ID'])) {
    $id = str_replace('VP', '', $_REQUEST['ID']);
    $filter[] = "id = ".intval($id);
}
if (isset($_REQUEST['ID_FROM'])) {
    $id_from = str_replace('VP', '', $_REQUEST['ID_FROM']);
    $filter[] = "id >= ".intval($id_from);
}
if (isset($_REQUEST['ID_TO'])) {
    $id_to = str_replace('VP', '', $_REQUEST['ID_TO']);
    $filter[] = "id <= ".intval($id_to);
}

$where = $filter ? "WHERE ".implode(" AND ", $filter) : "";

// Получаем заказы
$ordersRaw = $db->getAll("SELECT * FROM orders $where");

$result = [];
$total_weight = 0;
foreach ($ordersRaw as $order) {

    // Получаем товары заказа
    $orderProds = $db->getAll("SELECT * FROM order_prods WHERE order_id=?i", $order['id']);
    
    // Формируем массив товаров
    $items = [];
    foreach ($orderProds as $prod) {
        $weight = (int)$prod['qty'] * (float)$prod['weight'];
        $total_weight +=$weight;
        // Парсим цены для разных количеств
        $prices = !empty($prod['prices']) ? json_decode($prod['prices'], true) : [];
        
        $items[] = [
            "ID" => $prod['id'],
            "discount_percent" => 0, // Можно рассчитать если есть данные
            "PRODUCT_ID" => $prod['article'],
            "ORDER_ID" => $order['id'],
            "NAME" => $prod['article'],
            "SKU" => $prod['article'],
            "MANUFACTURER" => "Vanpak", // Можно добавить если есть в данных
            "DESC" => $prod['title'],
            "QUANTITY" => (int)$prod['qty'],
            "WEIGHT" => (float)$prod['weight'],
            "PRICE" => (float)$prod['price'],
            "PIC" => "https://dev.vanpak.ru/img/" . $prod['img'] ?? null,
            "LINK" => null,
            "PRODUCT_STOCK" => "eicom_stock",
            "STOCK_PRICES" => $prices,
            "STOCK_PRICE" => (string)$prod['price'],
            "partnumber" => $prod['article']
        ];
    }
    
    // Определяем способ доставки
    $delivery = $order['deliveryType']==1? 'Самовывоз из пункта выдачи':'Доставка курьером';
    $payment = $order['userType']==1? 'Оплата на сайте':'Безналичная оплата (юридическое лицо)';
    
	$delivery_store_address = $order['deliveryAddressStreet'].', '.$order['deliveryAddressHouse'];
	if ($order['deliveryAddressRoom']) {
		$delivery_store_address .= ", " . $order['deliveryAddressRoom'];
	}
    // Формируем итоговый массив заказа
    $orderID = "VP" . strval($order['id']);
    $result[$orderID] = [
        "allow_payment" => 0,
        "city" => $order['deliveryCity'] ?? '',
        "crm_order_id" => $order['crm_order_id'],
        "delivered" => 0,
        "delivery_id" => $order['deliveryType'] == 1 ? 3 : 4,
        "delivery_price" => (int)$order['sumDelivery'],
        "delivery_store_id" => $order["deliveryPickupPointCode"],
        "delivery_store_address" => $delivery_store_address . ', '.$order['deliveryCity'],
        "email" => $order['email'],
        "house" => $order['deliveryAddressHouse'] ?? '',
        "id" => $orderID,
        "inn" => $order['userCompayInn'] ?? '',
        "ip" => $order['ip'] ?? '',
        "name" => $order['name2']?$order['name2']:$order['name'],
        "payed" => $order['payed'] ?? 0,
        "payment_id" => $order['payment_id'] ?? 1,
        "phone" => $order['phone2']? preg_replace('/[^0-9]/', '', $order['phone2']):preg_replace('/[^0-9]/', '', $order['phone']),
        "postal_code" => $order['deliveryCityPostalCode'] ?? '',
        "receipt_link" => null,
        "receipt_refund_link" => null,
        "refunded" => 0,
        "room" => $order['deliveryAddressRoom'] ?? '',
        "sdek_dispatch_date" => null,
        "sdek_dispatch_number" => null,
        "street" => $order['deliveryAddressStreet'] ?? '',
        "text" => $order['text'] ?? '',
        "total_discount" => (int)($order['couponSum'] ?? 0),
        "total_discount_bonuses" => 0,
        "total_weight" => round($total_weight, 2),
        "user_id" => "",
        "utm" => null,
        "delivery" => $delivery,
        "payment" => $payment,
        "STATUS" => $order['status'] ?? 1,
        "coupon_code" => $order['coupon_code'],
        "coupon_amount" => $order['coupon_amount'],
        "coupon_amount_type" => $order['coupon_amount_type'],
        "total_price" => (float)$order['sumTotal'],
        "items_price" => (float)$order['sumProducts'],
        "ITEMS" => $items
    ];
}

die(json_encode($result, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));