<?php
require_once($_SERVER['DOCUMENT_ROOT'] . "/config.php");

require_once("CdekPickupPoints.php");

$points_arr = [];

$cityCode = $_POST['city'] ?? '';
$city_data = $db->getRow("SELECT *,UNIX_TIMESTAMP(pickuppoints_cdek_was_updated_at) as pickuppoints_cdek_was_updated_at_unix  FROM cities WHERE id  = ?i",$cityCode);

if (isset($city_data['id'])) {
   $points = $db->getAll("SELECT * FROM pickup_points_cdek WHERE city_id = ?i", $cityCode);
   
   foreach ($points as $key => $point) {

      $point_data = json_decode($point['data'],true);
      
      $arr = [ "@attributes" => [
                    'Type'=>"PVZ",
                    'Code'=> $point_data['code'],
                    'coordY'=> $point_data['location']['latitude'],
                    'coordX'=> $point_data['location']["longitude"],
                    'Name'=> $point_data["name"],
                    'WorkTime'=> $point_data["work_time"],
                    'AddressComment'=> $point_data['address_comment'],
                    'AddressWithoutCity'=> "{$point_data['location']['address']}",
                    'Address'=> "{$point_data['location']['postal_code']} {$point_data['location']['city']} {$point_data['location']['address']}",
                    'PostalCode'=> $point_data['location']['postal_code'],
                   ] ]; 

      $points_arr[] = $arr;
   }

   if (count($points) == 0 || !$city_data['pickuppoints_cdek_was_updated_at_unix'] || $city_data['pickuppoints_cdek_was_updated_at_unix'] && (time() - $city_data['pickuppoints_cdek_was_updated_at_unix']) > (30 * 24 * 60 * 60)) {
      $cdekPickPoints->updatePickupPoints($city_code);
      
   }

   echo json_encode(['good' => true, 'data' => ["Pvz"=>$points_arr]]);

}else{
      echo json_encode(['good' => false, 'error' => 'Пустой ответ от сервера']);

}


