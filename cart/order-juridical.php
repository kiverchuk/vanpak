<?php

require_once($_SERVER['DOCUMENT_ROOT'] . "/config.php");

if (
   !empty($_POST['order_name']) &&
   !empty($_POST['order_email'])
) {

   $act =  "INSERT INTO";
   $current_date_time = date('Y-m-d H:i:s');

   $query = $db->parse(
      "INSERT INTO `order-juridical` (
            order_email, 
            order_name, 
            order_inn, 
            order_tel, 
            order_type, 
            order_adres, 
            order_items,
            order_date,
            delivery,
            totalOrderSum,
            deliveryPrice
        ) VALUES (
            ?s, 
            ?s, 
            ?s, 
            ?s, 
            ?s, 
            ?s,
            ?s,
            ?s,
            ?s,
            ?s,
            ?s
        )",
      $_POST['order_email'],
      $_POST['order_name'],
      $_POST['order_inn'],
      $_POST['order_tel'],
      $_POST['order_type'],
      $_POST['order_adres'],
      json_encode($_POST['order_items']),
      $current_date_time,
      $_POST['delivery'],
      $_POST['totalOrderSum'],
      $_POST['deliveryPrice']
   );

   $db->query($query);
} else {
   echo "Неверный запрос или отсутствуют обязательные поля!";
}
