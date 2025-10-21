<?php


$city = $_POST['city'] ?? '';


$url = "https://integration.cdek.ru/pvzlist.php?Account=pisCYfUVBqq9G31v2KA6guYe6VWc81AS&Secure%20password=YHbcaWdsXeB9YQixnedvMMLn22r2AoZ5&cityid=$city";


$ch = curl_init();


curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);


$headers = [];
curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);


$response = curl_exec($ch);


if (curl_errno($ch)) {
   echo 'Ошибка cURL: ' . curl_error($ch);
} else {

   if ($response) {

      libxml_use_internal_errors(true);
      $xml = simplexml_load_string($response);

      if ($xml === false) {

         echo json_encode(['good' => false, 'error' => 'error ' . libxml_get_errors()]);
      } else {

         $json = json_encode($xml);
         $data = json_decode($json, true);

         echo json_encode(['good' => true, 'data' => $data]);
      }
   } else {

      echo json_encode(['good' => false, 'error' => 'Пустой ответ от сервера']);
   }
}


curl_close($ch);
