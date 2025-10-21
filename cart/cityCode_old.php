<?php


$city = $_POST['city'] ?? '';


$url = 'http://integration.cdek.ru/v1/location/cities/json?countryCode=RU&cityName='. urlencode($city);


$curl = curl_init();


curl_setopt_array($curl, array(
CURLOPT_URL => $url,
CURLOPT_RETURNTRANSFER => true,
CURLOPT_ENCODING => '',
CURLOPT_MAXREDIRS => 10,
CURLOPT_TIMEOUT => 0,
CURLOPT_FOLLOWLOCATION => true,
CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
CURLOPT_CUSTOMREQUEST => 'GET',
));


$response = curl_exec($curl);




if (curl_errno($curl)) {

   echo json_encode(['good' => false, 'data'=>[], 'response' => $response, "url" => $url, 'error' => curl_error($curl)]);

} else {

   if ($response) {

      libxml_use_internal_errors(true);



      $data = json_decode($response, true);

      if ($data) {

         echo json_encode(['good' => true, 'data' => $data, "url" => $url, 'city' => urlencode($city)]);

      }else{
         echo json_encode(['good' => false, 'data'=>[],'response' => $response, "url" => $url, 'error' => 'Пустой ответ от сервера']);

      }

   } else {

      echo json_encode(['good' => false, 'data'=>[],'response' => $response, "url" => $url,'error' => 'Пустой ответ от сервера']);
   }
}


curl_close($curl);
