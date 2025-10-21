<?php

require_once($_SERVER['DOCUMENT_ROOT'] . "/config.php");

require_once $_SERVER['DOCUMENT_ROOT'] ."/classes/delivery/cdek.class.php";


set_error_handler("myErrorHandler");


function myErrorHandler($errno, $errstr, $errfile, $errline)
{

    $rez = date("Y-m-d H:i:s") . "\r\n".$errno." ".$errstr . "\r\n".$errline." ".$errfile."\r\n";
    file_put_contents("printOrder.log", $rez, FILE_APPEND);

}

//remove old files
$folderName = $_SERVER['DOCUMENT_ROOT'] . '/tmp/sdek-pdf/';
if (file_exists($folderName)) {
    foreach (new DirectoryIterator($folderName) as $fileInfo) {
        if ($fileInfo->isDot()) {
        continue;
        }

        if ($fileInfo->isFile() && time() - $fileInfo->getCTime() >= 60*24*60*60) {
            unlink($fileInfo->getRealPath());
        }
    }
}

file_put_contents("printOrder.log", json_encode($_POST));

$city = '';
$totalWeight = 3000;


$orderVars = array(
        'provider' => 'cdek', // cdek pickpoint boxberry
        'postalCode' => '',
        'orderId' => 'tst10022',
        'DispatchNumber' => '', // Если указан - то удаление прошлого и
                                // добавление
                                // нового
        'PostageType' => '10001', // Вид отправления, обязательное для pickpoint
                                 // 10001 - оплаченый заказ, при этом Sum=0,
                                 // 10003 - не оплаченый заказ (наложенный
                                 // платеж), при этом Sum >0
        
        'GettingType' => '102', // для Pickpoint тип сдачи отправления. 101 -
                                // вызов курьера, 102 - в окне приема СЦ. Если
                                // не указан используется 102
        'Sum' => 0,             // сумма к оплате для наложенного платежа
        'width'=>0,             // размеры. если не известны - 0
        'height'=>0,            // размеры. если не известны - 0
        'depth'=>0,             // размеры. если не известны - 0
        'senderCity' => 'Санкт-Петербург',
        'reciverCity' => 'Томск',
        'fio' => 'Василий',
        'orgname' => 'ООО Валенки',
        'phone' => '79234349995',
        'email' => 'demo@mail.rus.',
        'tariffId' => 139,
        'additionalCost' => 0,
        'comments' => 'Комментарий к заказу', // Обязательное
        'street' => 'Киевская',
        'house' => '93',
        'room' => 1,
        'PvzCode' => 'TOM10',
        'delivery_price' => 300,
        'price' => 130.6,
        'weight' => 1000,
        'inn' => '7708503727',
        'kpp' => '770801001',
        'r_s' => '30101810400110000225',
        'bank' => 'Банк Москвы',
        'kor_s' => '30101810400000000225',
        'bik' => '044525225',
        'Call'=>array(
            'Date'=>date("Y-m-01")."T".date("H:i:s"),
            'TimeBeg'=>'00:00:00',
            'TimeEnd'=>'23:59:59',
            'SendCityCode'=>'Санкт-Петербург',
            'SendPhone'=>'79234349995',
            'SenderName'=>'Михаил',
            'Comment'=>'Комментарий для курьера',
            'Address'=>array(
                'Street'=>'Улица',
                'House'=>'дом',
                'Flat'=>'кв'
            )
        ),
        'ITEMS' => array(
                array(
                        'sku' => 'ABC001',
                        'cost' => 0,
                        'postPayment' => 0,
                        'weight' => $totalWeight / 3,
                        'count' => 1,
                        'price' => 100,
                        'comment' => 'Транзистор ABC001 биполярный'
                ),
                array(
                        'sku' => 'SW1254',
                        'cost' => 0,
                        'postPayment' => 0,
                        'weight' => $totalWeight * 2 / 3,
                        'count' => 2,
                        'price' => 15.3,
                        'comment' => 'Реле индукционное высоковольтное'
                )
        )
);

if (isset($_POST['post_params']) && $_POST['post_params']) {
    $orderVars = $_POST['post_params'];
    
    $totalWeight = $_POST['post_params']['weight'];
} elseif (isset($_POST['form_params']) && $_POST['form_params']) {
    $orderVars = $_POST['form_params'];
    $totalWeight = $_POST['form_params']['weight'];
} elseif (isset($_POST) && $_POST) {
    $orderVars = $_POST;
    $totalWeight = $_POST['weight'];
} else {
   //die ('no post data');
}

$city = $_POST['city'] ?? '';


// $url = 'http://integration.cdek.ru/v1/location/cities/json?countryCode=RU&cityPostalCode='. urlencode($orderVars['postalCode']);


// $curl = curl_init();


// curl_setopt_array($curl, array(
// CURLOPT_URL => $url,
// CURLOPT_RETURNTRANSFER => true,
// CURLOPT_ENCODING => '',
// CURLOPT_MAXREDIRS => 10,
// CURLOPT_TIMEOUT => 0,
// CURLOPT_FOLLOWLOCATION => true,
// CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
// CURLOPT_CUSTOMREQUEST => 'GET',
// ));


// $response = curl_exec($curl);
// curl_close($curl);

// $data = json_decode($response, true);


// file_put_contents("printOrder1.log", date("Y-m-d H:i:s") . "\r\n".json_encode($_POST)."\r\n",FILE_APPEND);
// $orderVars['sendCityCode']  = $db->getOne('SELECT id FROM `cities`  WHERE `cityName` LIKE ?s',$orderVars['senderCity'] ); 

// $cityData = $db->getRow('SELECT cities.id, IFNULL(cities.cityName,IFNULL(postalcodes.CITY_1, IFNULL(postalcodes.CITY, postalcodes.REGION))) as cityName FROM `postalcodes` LEFT JOIN cities ON (cities.regionName LIKE postalcodes.REGION AND (cities.cityName LIKE IFNULL(postalcodes.CITY_1,IFNULL(postalcodes.CITY, postalcodes.REGION)))) WHERE `INDEX` LIKE ?s',$orderVars['postalCode'] );
// if (isset($cityData['cityName'])) {

//     $orderVars['recCityCode'] = isset($cityData['id'])?$cityData['id']:"";

//     $orderVars['recCityName']  = str_replace('"', "", $cityData['cityName']); 

// }



$orderVars['phone'] = preparePhone($orderVars['phone']);
ob_start();
print_r($orderVars);
$str = ob_get_contents();
ob_end_clean();
$fp = fopen('orderprint.log','a+');
fwrite($fp,"\n".$str."\n");
fclose($fp);

if (! isset($orderVars['provider']) || $orderVars['provider'] == 'cdek') {
    $delivery = new CDEK($orderVars, $city, $totalWeight, $db);
    $orderResult = simplexml_load_string($delivery->addOrder());
    ob_start();
    print_r($orderResult);
    $str = ob_get_contents();
    ob_end_clean();
    $fp = fopen('orderprint.log','a+');
    fwrite($fp,"\n\nRESPONSE\n\n".$str."\n");
    fclose($fp);
    if ($orderResult->Order[0]) {
        $oOrder = $orderResult->Order[0];
        $attr = $oOrder->attributes();
        if ($attr['DispatchNumber']) {
            $crm_order_id = str_replace('cp-', '', $orderVars['orderId']);
            // $db->query('UPDATE `order` SET sdek_dispatch_number=?i,sdek_dispatch_date=NOW() WHERE crm_order_id=?i',intval($attr['DispatchNumber']),intval($crm_order_id));
            for($i=1;$i<7;$i++){
             sleep(7);
             $printResult = $delivery->printOrder('', $attr['DispatchNumber']); 
	     //file_put_contents('print_cdek', $printResult, FILE_APPEND);
	     if (!empty($printResult) && strpos($printResult, '<?xml')!==0 ){
	       break;
	     }	
	     if ($i==6){

              file_put_contents('print_cdek', "Ваш заказ №".$orderVars['orderId']."\n", FILE_APPEND);
              file_put_contents('print_cdek', $printResult."\n", FILE_APPEND);
	     } 	
	    }	

//            sleep(5);
            $printResult = $delivery->printOrder('', $attr['DispatchNumber']);

            if (stristr($printResult, '<?xml')) {
                file_put_contents('orderprint1.log', json_encode($orderResult) ."\r\n",FILE_APPEND);
                die(json_encode($orderResult));
            } else {
                if (file_exists($_SERVER['DOCUMENT_ROOT'] . '/tmp/sdek-pdf/' . $attr['DispatchNumber'] . '.pdf')) {
                    @unlink(
                        $_SERVER['DOCUMENT_ROOT'] . '/tmp/sdek-pdf/' .
                                 $attr['DispatchNumber'] . '.pdf');
                }
                
                $fp = fopen(
                        $_SERVER['DOCUMENT_ROOT'] . '/tmp/sdek-pdf/' .
                                 $attr['DispatchNumber'] . '.pdf', 'a+');
                fwrite($fp, $printResult);
                fclose($fp);
                // echo $printResult;
                die(
                        json_encode(
                                array(
                                        'DispatchNumber' => '' .
                                                 $attr['DispatchNumber'],
                                                'file' => '/tmp/sdek-pdf/' .
                                                 $attr['DispatchNumber'] . '.pdf'
                                )));
            }
        } else {
            die(json_encode($orderResult));
        }
    } else {
        die(json_encode($orderResult));
    }
} 

echo "ERROR: No action";
function preparePhone($phone)
{
    $phone = str_replace(array(
            "+",
            "(",
            ")",
            " ",
            "-",
            "_"
    ), "", trim($phone));
    if (substr($phone, 0,1) == '8' && strlen($phone) == 11) {
        $phone = '7'.substr($phone,1,10);
    } elseif (strlen($phone) == 10) {
        $phone = '7'.$phone;
    }
    return $phone;
}

function ucname($string) {
    $string =ucwords(strtolower($string));

    foreach (array('-', '\'') as $delimiter) {
      if (strpos($string, $delimiter)!==false) {
        $string =implode($delimiter, array_map('ucfirst', explode($delimiter, $string)));
      }
    }
    return $string;
}