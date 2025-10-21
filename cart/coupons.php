<?php
// coupons.php
require_once($_SERVER['DOCUMENT_ROOT'] . "/config.php");

$couponCode = $_POST['code'] ?? '';
$sum = $_POST['sum'] ?? '';
$discount = '';
$type = '';


if ($couponCode) {
   try {

      $couponsAll = $db->getAll("SELECT coupons_code,coupons_sum, coupons_id,coupons_use,coupons_type, coupons_discount,coupons_data1, coupons_data2, coupons_quantity  FROM coupons");


      $couponFound = false;

      foreach ($couponsAll as $coupon) {
         if ($coupon['coupons_code'] === $couponCode) {
            $couponFound = true;

            $current_use_count = intval($coupon['coupons_use']);

            $currentDate = date("Y-m-d");

            $couponStartDate = $coupon['coupons_data1'];
            $couponEndDate = $coupon['coupons_data2'];

            if ($currentDate < $couponStartDate) {
               echo json_encode(['found' => false, 'code' => $couponCode, 'text' => '5']);
               return;
            }
            if ($currentDate > $couponEndDate) {
               echo json_encode(['found' => false, 'code' => $couponCode, 'text' => '5',]);
               return;
            }




            if ($coupon['coupons_quantity'] === 'одноразовый' && $current_use_count > 0) {
               echo json_encode(['found' => false, 'code' => $couponCode, 'text' => '3']);
               return;
            }

            if ($coupon['coupons_sum'] > $sum) {
               echo json_encode(['found' => false, 'code' => $couponCode, 'text' => '4', 'min' => $coupon['coupons_sum']]);
               return;
            }


            $my_id = intval($coupon['coupons_id']);
            $discount = $coupon['coupons_discount'];
            $type = $coupon['coupons_type'];


            $new_value = $current_use_count + 1;

            $query = $db->parse("UPDATE coupons SET coupons_use = ?i WHERE coupons_id = ?i", $new_value, $my_id);
            $db->query($query);

            break;
         }
      }


      if ($couponFound) {
         echo json_encode(['found' => true, 'code' => $couponCode, 'text' => '1', 'discount' => $discount,  'type' =>  $type, 'min' => $coupon['coupons_sum']]);
      } else {
         echo json_encode(['found' => false, 'code' => $couponCode, 'text' => '2']);
      }
   } catch (Exception $e) {

      echo json_encode(['found' => false, 'error' => 'Ошибка базы данных: ' . $e->getMessage()]);
   }
} else {
   echo json_encode(['found' => false, 'error' => 'Промокод не существует, проверьте правильность ввода']);
}
