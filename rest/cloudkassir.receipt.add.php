<?php
require_once($_SERVER['DOCUMENT_ROOT'] . "/config.php");

header('Content-type: application/json');
function myErrorHandler($errno, $errstr, $errfile, $errline)
{
    echo $rez = "\r\n".date("Y-m-d H:i:s") . "\r\n".$errno." ".$errstr . "\r\n".$errline." ".$errfile;
    file_put_contents('cloudkassir.receipt.add.log', $rez, FILE_APPEND);
    // exit();

}

file_put_contents('cloudkassir.receipt.add.log', "");
if (isset($_GET['key']) && $_GET['key']=='1f2de064-5a20-4817-ad03-78f15989ace9' && isset($_POST['InvoiceId'])) {
file_put_contents('cloudkassir.receipt.add.log', json_encode($_POST),FILE_APPEND);

	// $order_id =  intval(stristr($_POST['InvoiceId'], "/", true));
	list($order_id,$payment_id) = explode("/",$_POST['InvoiceId']);
	$order_id = intval($order_id);
	$payment_id = intval($payment_id);
	$order_exist =  $db->getRow("SELECT id,user_id,total_price FROM `order` WHERE id = ?i",$order_id);
	if (isset($order_exist['id'])) {
		$Receipt = json_decode($_POST['Receipt'],true);	
		if ($_POST['Type']!='IncomeReturn') {
			$db->query("UPDATE `order` SET receipt_link = ?s WHERE id =?i",$Receipt['TinyUrl'],$order_id);

			if (round($order_exist['total_price']/100*15) >=1) {
				$plus = round($order_exist['total_price']/100*15);
				$bonuses_id = $db->getOne('SELECT id FROM user_bonuses WHERE order_id = ?i',$order_id);
				if ($bonuses_id) {
					$db->query('UPDATE `user_bonuses` SET plus=?i, payment_id=?i WHERE order_id=?i',$plus,$payment_id,$order_id);
				}else{
				    if (intval($order_exist['user_id'])>0) {
				        $db->query('INSERT INTO `user_bonuses` SET plus=?i, user_id=?i, payment_id=?i,order_id=?i ON DUPLICATE KEY UPDATE plus=?i',$plus,$order_exist['user_id'],$payment_id,$order_id,$plus);
				    }                      
				}            
	        }
		}else{
			$db->query("UPDATE `order` SET receipt_refund_link = ?s WHERE id =?i",$Receipt['TinyUrl'],$order_id);
			$db->query('DELETE FROM `user_bonuses` WHERE payment_id=?i',$payment_id);
		}
	}

	$ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, 'https://cp.tmecrm.ru/api/individual/receipt.add.php?key=1f2de064-5a20-4817-ad03-78f15989ace9');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
        curl_setopt($ch, CURLOPT_VERBOSE, 1);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS,http_build_query($_POST));
        $result_json = curl_exec($ch);
        curl_close($ch);
        die($result_json);
}
die(json_encode(['code'=>404]));

?>