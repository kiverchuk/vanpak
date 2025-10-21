<?php
class CdekPickupPoints
{

    private $db = null;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function updatePickupPoints($city_id) {


        // URL API Яндекс.Такси
        $api_url = 'https://backend.eicom.ru/country/deliverypoints';

        $city = $this->db->getRow("SELECT id, cityName, regionName FROM cities WHERE id = ?i", $city_id);

        if (isset($city['id'])) {
            $post_data = json_encode(['city_code' => $city['id']]);
       
        // Получение токена аутентификации
            $urlAuth = "https://api.cdek.ru/v2/oauth/token";
            
            $optionsAuth = [
                'http' => [
                    'method' => 'POST',
                    'header' => "Content-Type: application/x-www-form-urlencoded\r\n",
                    'content' => http_build_query([
                        'grant_type' => 'client_credentials',
                        'client_id' => 'pisCYfUVBqq9G31v2KA6guYe6VWc81AS',
                        'client_secret' => 'YHbcaWdsXeB9YQixnedvMMLn22r2AoZ5'
                    ])
                ]
            ];
            
            $contextAuth = stream_context_create($optionsAuth);
            $responseAuth = file_get_contents($urlAuth, false, $contextAuth);
            
            if ($responseAuth === FALSE) {
                throw new Exception('Ошибка при получении токена аутентификации');
            }
            
            // Проверка валидности JSON
            $resultAuth = json_decode($responseAuth, true);
            if (json_last_error() !== JSON_ERROR_NONE) {
                http_response_code(400);
                echo json_encode([
                    'message' => 'Error: isNotValidJSON',
                    'variant' => 'error'
                ]);
                exit;
            }
            
            // Получение данных о тарифах
            $url = "https://api.cdek.ru/v2/deliverypoints?type=PVZ&weight_max=35&city_code=".$city['id'];
            

            
            $options = [
                'http' => [
                    'method' => 'GET',
                    'header' => "Content-Type: application/json\r\n" .
                               "Accept: application/json\r\n" .
                               "Authorization: Bearer " . $resultAuth['access_token'],
                ]
            ];
            
            $context = stream_context_create($options);
            $response = file_get_contents($url, false, $context);
            
            if ($response === FALSE) {
                throw new Exception('Ошибка при получении данных о тарифах');
            }
            
            // Проверка валидности JSON
            $resultPickupPoints = json_decode($response, true);
            if (json_last_error() !== JSON_ERROR_NONE) {
                http_response_code(400);
                echo json_encode([
                    'message' => 'Error: isNotValidJSON',
                    'variant' => 'error'
                ]);
                exit;
            }




            $this->db->query("UPDATE cities SET pickuppoints_cdek_was_updated_at = NOW()  WHERE id = ?i", $city['id'] );
            $this->db->query("DELETE FROM pickup_points_cdek WHERE city_id = ?i", $city_code);

            if (is_array($resultPickupPoints) && count($resultPickupPoints)>0) {

                foreach ($resultPickupPoints as $key => $pickuppoint) {
                    $this->db->query('INSERT IGNORE INTO pickup_points_cdek SET city_id=?i, pickup_point_id=?s, data=?s',$city['id'],$pickuppoint['code'],json_encode($pickuppoint));
                }
            }
        }
    }
}
?>