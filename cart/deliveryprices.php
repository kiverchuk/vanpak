<?php


$client_id = 'pisCYfUVBqq9G31v2KA6guYe6VWc81AS';
$client_secret = 'YHbcaWdsXeB9YQixnedvMMLn22r2AoZ5';

$token_curl = curl_init();

curl_setopt_array($token_curl, array(
   CURLOPT_URL => 'https://api.cdek.ru/v2/oauth/token',
   CURLOPT_RETURNTRANSFER => true,
   CURLOPT_ENCODING => '',
   CURLOPT_MAXREDIRS => 10,
   CURLOPT_TIMEOUT => 0,
   CURLOPT_FOLLOWLOCATION => true,
   CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
   CURLOPT_CUSTOMREQUEST => 'POST',
   CURLOPT_POSTFIELDS => http_build_query(array(
      'client_id' => $client_id,
      'client_secret' => $client_secret,
      'grant_type' => 'client_credentials'
   )),
   CURLOPT_HTTPHEADER => array(
      'Content-Type: application/x-www-form-urlencoded',
   ),
));


$token_response = curl_exec($token_curl);
curl_close($token_curl);


if ($token_response) {
   $token_data = json_decode($token_response, true);
   $access_token = $token_data['access_token'] ?? '';


   if (!$access_token) {
      echo 'Ошибка: Токен не получен';
      exit;
   }


   $city = $_POST['city'] ?? '';
   $totalWeight = $_POST['totalWeight'] ?? 1000;


   $curl = curl_init();

   curl_setopt_array($curl, array(
      CURLOPT_URL => 'https://api.cdek.ru/v2/calculator/tarifflist',
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => '',
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 0,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => 'POST',
      CURLOPT_POSTFIELDS => json_encode(array(
         'tariff_code' => '136',
         'from_location' => array('code' => '137'),
         'to_location' => array('code' => $city),
         'packages' => array(
            // 'length' => 20,
            // 'width' => 20,
            // 'height' => 20,
            'weight' => $totalWeight 
         )
      )),
      CURLOPT_HTTPHEADER => array(
         'Content-Type: application/json',
         "Authorization: Bearer $access_token",
      ),
   ));

   $response = curl_exec($curl);
   curl_close($curl);


   echo $response;
} else {
   echo 'Ошибка: Не удалось получить токен';
}
