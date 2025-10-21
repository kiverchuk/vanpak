<?php
require_once($_SERVER['DOCUMENT_ROOT'] . "/config.php");


$city = $_POST['city'] ?? '';
$cityData = $db->getAll("SELECT *,id as cityCode FROM cities WHERE cityName  LIKE ?s",$city);






if (isset($cityData['id'])) {

   echo json_encode(['good' => false, 'data'=>[], 'response' => $response, "url" => $url, 'error' => curl_error($curl)]);

} else {

      echo json_encode(['good' => true, 'data' => $cityData,  'city' => urlencode($city)]);

}


