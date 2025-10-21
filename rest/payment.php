<?php
header('Content-Type: application/json');

require_once($_SERVER['DOCUMENT_ROOT'] . "/config.php");


set_error_handler("myErrorHandler");

function myErrorHandler($errno, $errstr, $errfile, $errline)
{
    $filed = "payment.log";
    $rez = date("Y-m-d H:i:s") . "\r\n".$errno." ".$errstr . "\r\n".$errline." ".$errfile. "\r\n";
    file_put_contents($filed, $rez,FILE_APPEND);


}

$resultCRMtext = "";
$crmUrl = 'https://crm.eicom.ru/api_vanpak/individual/payment.add.php?key=d4fdf6e3-52ef-4017-a33f-bc56f6afca26&id=';
try {
    $cancelNotify = ["REFUNDED", "REVERSED", "REJECTED", "PARTIAL_REFUNDED"];
    // $requestBody = json_decode(file_get_contents('php://input'), true);
    $json = file_get_contents('php://input');
    $requestBody = json_decode($json,true);
    file_put_contents("payment.log", "\r\n" . date("Y-m-d H:i:s") ." ". $json . "\r\n",FILE_APPEND);

    // $requestBody = $_POST;
    
    $ordernumber = $requestBody['OrderId'];
    $ordernumber = str_replace("VP", "", $requestBody['OrderId']);
    // file_put_contents("payment.log", date("Y-m-d H:i:s") ." ". "ordernumber after str_replace ". $ordernumber . "\r\n", FILE_APPEND);

    $ordernumber = trim($ordernumber);
    $ordernumber = intval($ordernumber);
    
    $paymentId = intval($requestBody['PaymentId']);
    $status = 1;
    $payed = 0;
    $refunded = 0;
    
    if (in_array($requestBody['Status'], $cancelNotify)) {
        $status = 7;
    	$refunded = 1;
    }
    
    if ($requestBody['Success'] === true && $requestBody['Status'] === "CONFIRMED") {
        $payed = 1;
        $status = 5;
    }
    
    if ($status !== 1) {
        // Здесь предполагается, что у вас есть класс Orders для работы с MongoDB
        $currentOrder = $db->getRow("SELECT * FROM orders WHERE id=?i",$ordernumber);
        file_put_contents("payment.log", date("Y-m-d H:i:s") ." ". json_encode($currentOrder) . "\r\n",FILE_APPEND);
        
        if (!$currentOrder) {
            http_response_code(200);
            echo "OK";
            file_put_contents("payment.log", date("Y-m-d H:i:s") ." ". "Order not found ". $ordernumber . "\r\n", FILE_APPEND);
            exit();
        }
        
        $paymentAmount = $requestBody['Amount'] / 100;
        $orderAmount = $currentOrder['sumTotal'];
        
        if ($paymentAmount == intval($orderAmount) || $status === 7) {
            
        	$currentOrder = $db->query("UPDATE orders SET status=?i,payed=?i,refunded=?i,payment_id=?i WHERE id=?i", $status, $payed, $refunded, $paymentId, $ordernumber);

            $crmUrl .= $requestBody['OrderId'] . "&amount=" . strval(($requestBody['Amount'] / 100)) . 
                "&number=" . $requestBody['PaymentId'] . "&date=" . date("d.m.Y") . 
                ($status === 7 ? "&is_refund=1" : "");
            
            // Отправка запроса к CRM
                  $arrContextOptions=array(
                    "ssl"=>array(
                            "verify_peer"=>false,
                            "verify_peer_name"=>false,
                    ),
            );
            
            file_put_contents("payment.log", date("Y-m-d H:i:s") ." ".$crmUrl. "\r\n",FILE_APPEND);
                
            $resultCRMtext = file_get_contents($crmUrl,false,stream_context_create($arrContextOptions));


            $resultCRM = json_decode($resultCRMtext, true);
            file_put_contents("payment.log", date("Y-m-d H:i:s") ." ".$resultCRMtext. "\r\n",FILE_APPEND);
            if ($resultCRM) {
                if (isset($resultCRM['status']) && $resultCRM['status'] === 'ok') {
                    http_response_code(200);
                    echo "OK";
                    exit();
                } else {
                    error_log("rest/payment error crm response != ok: " . 
                        $crmUrl . " " . json_encode($requestBody) . " " . $resultCRMtext);
                    http_response_code(400);
                    echo "ERROR";
                    exit();

                }
            } else {
                http_response_code(400);
                echo "ERROR";
                    exit();

            }
        } else {
            error_log("rest/payment error paymentAmount != orderAmount: " . 
                $crmUrl . " " . json_encode($requestBody) . " " . $paymentAmount . " " . $orderAmount);
            
            http_response_code(403);
            echo json_encode([
                'status' => 'ERROR',
                'message' => 'paymentAmount != orderAmount'
            ]);
                    exit();

        }
    } else {
        http_response_code(200);
        echo "OK";
                    exit();

    }
} catch (Exception $error) {
    $errorText = $error->getMessage();
    error_log("rest/payment " . json_encode($requestBody) . " " . $errorText);
    
    http_response_code(403);
    echo $errorText;
                    exit();
    
}
?>
