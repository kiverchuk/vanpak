<?php
header('Content-Type: application/json');
require_once($_SERVER['DOCUMENT_ROOT'] . "/config.php");
require_once($_SERVER['DOCUMENT_ROOT'] .'/vendor/phpmailer/phpmailer/class.phpmailer.php');
require_once($_SERVER['DOCUMENT_ROOT'] .'/vendor/phpmailer/phpmailer/class.smtp.php');
set_error_handler("myErrorHandler");

function myErrorHandler($errno, $errstr, $errfile, $errline)
{
$filed = "makeOrder.log";
$rez = date("Y-m-d H:i:s") . "\r\n".$errno." ".$errstr . "\r\n".$errline." ".$errfile. "\r\n";
file_put_contents($filed, $rez,FILE_APPEND);


}

try {

file_put_contents("makeOrder.log","\r\n".json_encode($_POST)."\r\n");


   $query = $db->parse(
  "INSERT INTO `orders` SET
			name = ?s, 
			name2 = ?s, 
			phone = ?s, 
			phone2 = ?s, 
			email = ?s, 
			`text` = ?s, 
			ip = ?s, 
			userType = ?i,
			deliveryType = ?i,
			userCompayInn = ?s,
			userCompayName = ?s,
			deliveryCity = ?s,
			deliveryCityPostalCode = ?s,
			deliveryPickupPointCode = ?s,
			deliveryAddressStreet = ?s,
			deliveryAddressHouse = ?s,
			deliveryAddressRoom = ?s,
			sumTotal = ?i,
			sumDelivery = ?i,
			sumProducts = ?i,
			coupon_code = ?s,
			coupon_amount = ?s,
			coupon_amount_type = ?s

  ",

  	$_POST['userName'],
  	isset($_POST['userNameSecond'])? $_POST['userNameSecond']:"",
	$_POST['userPhone'],
	isset($_POST['userPhoneSecond'])? $_POST['userPhoneSecond']:"", 
	$_POST['userEmail'], 
	isset($_POST['comment'])? $_POST['comment']:"", 
	$_POST['userIP'], 
	intval($_POST['userType']), 
	intval($_POST['deliveryType']), 
	isset($_POST['userCompanyInn'])? $_POST['userCompanyInn']:"", 
	isset($_POST['userCompanyName'])? $_POST['userCompanyName']:"", 
	$_POST['deliveryCity'], 
	$_POST['deliveryCityPostalCode'], 
	isset($_POST['deliveryPickupPointCode'])? $_POST['deliveryPickupPointCode']:"", 
	$_POST['deliveryAddressStreet'], 
	$_POST['deliveryAddressHouse'], 
	isset($_POST['deliveryAddressRoom'])? $_POST['deliveryAddressRoom']:"", 
	intval($_POST['sumTotal']), 
	intval($_POST['sumDelivery']), 
	intval($_POST['sumProducts']),
	$_POST['coupon_code'] ?? NULL, 
	$_POST['coupon_amount'] ?? NULL, 
	$_POST['coupon_amount_type'] ?? NULL 

   );
	file_put_contents("makeOrder.log", $query,FILE_APPEND);


   $db->query($query);


 	$order_id = $db->insertId();
   if ($order_id) {

   	foreach ($_POST['products'] as $key => $prod) {
   		$db->query("INSERT INTO order_prods SET order_id = ?i, article = ?s, title = ?s, prices = ?s, img = ?s, qty=?i, price=?i, sum=?i,weight=?s", $order_id, $prod['articul'], $prod['title'], $prod['prices'], $prod['linkImg'], $prod['qty'], $prod['priceForOne'],$prod['sum'],$prod['weight']);

   	}
		
		$template = file_get_contents('order_email_template.html');
		// Генерируем строки таблицы товаров
		$productsRows = '';
		foreach ($_POST['products'] as $prod) {
		$productsRows .= '<tr>';
		$productsRows .=  '<tr><td valign="middle" class="table-cart__row" style="Margin: 0; background: #F9F9F9; border-collapse: collapse !important;  font-size: 0; padding: 0; padding-bottom: 0; padding-top: 10px; text-align: left; word-break: break-word; word-wrap: break-word;"><table align="left" border="0" cellpadding="0" cellspacing="0" role="presentation" width="100%" style="border-collapse: collapse; border-spacing: 0; mso-cellspacing: 0; mso-padding-alt: 0;"><tr><td class="table-cart__col" style="Margin: 0; border-collapse: collapse !important; direction: ltr; display: inline-block;  font-size: 0; padding: 0 10px 10px 10px; word-break: break-word; word-wrap: break-word;"><table align="left" border="0" cellpadding="0" cellspacing="0" role="presentation" width="100%" style="border-collapse: collapse; border-spacing: 0; max-width: 320px; mso-cellspacing: 0; mso-padding-alt: 0;"><tr><td valign="middle" class="table-cart__image" style="Margin: 0; border-collapse: collapse !important; display: inline-block;  font-size: 0; overflow: hidden; padding: 0; word-break: break-word; word-wrap: break-word;"><a href="https://dev.vanpak.ru/'.$prod['link'].'" style="color:black;text-decoration:none;"><img width="70" height="70" src="https://dev.vanpak.ru/img/'.$prod['linkImg'].'" alt border="0" style="-ms-interpolation-mode: bicubic; border: none; clear: both; display: inline-block; height: 70px; max-width: 100%; min-width: 70px; object-fit: cover; outline: none; width: 70px;"></a></td><td valign="middle" class="table-cart__content" style="Margin: 0; border-collapse: collapse !important;  font-size: 0; padding: 0; word-break: break-word; word-wrap: break-word;"><table align="left" border="0" cellpadding="0" cellspacing="0" role="presentation" width="100%" style="border-collapse: collapse; border-spacing: 0; mso-cellspacing: 0; mso-padding-alt: 0;"><tr><td class="table-cart__text" style="Margin: 0; border-collapse: collapse !important; color: #0a0a0a;  font-size: 14px; font-weight: 400; line-height: 114%; padding: 0; padding-left: 10px; text-align: left; word-break: break-word; word-wrap: break-word;"><a href="https://dev.vanpak.ru/'.$prod['link'].'" style="color:black;text-decoration:none;">'.$prod['title'].'</a></td></tr><tr style="mso-hide: all;line-height:0;font-size:0"><td class="expander" height="0" style="-moz-hyphens: auto; -webkit-hyphens: auto; Margin: 0; border-collapse: collapse !important;  font-size: 16px; hyphens: auto; line-height: 0; padding: 0; visibility: hidden; word-break: break-word; word-wrap: break-word;">                                                                                                                                                                                         </td></tr></table></td></tr></table></td><td class="table-cart__col" style="Margin: 0; border-collapse: collapse !important; direction: ltr; display: inline-block;  font-size: 0; padding: 0 0 10px 0; word-break: break-word; word-wrap: break-word;"><table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" width="100%" style="border-collapse: collapse; border-spacing: 0; max-width: 220px; mso-cellspacing: 0; mso-padding-alt: 0;"><tr><td class="table-cart__result" style="Margin: 0; border-collapse: collapse !important;  font-size: 0; padding: 0; word-break: break-word; word-wrap: break-word;"><table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" width="100%" style="border-collapse: collapse; border-spacing: 0; mso-cellspacing: 0; mso-padding-alt: 0;"><tr><td valign="middle" class="table-cart__num" style="Margin: 0; border-collapse: collapse !important; color: #0a0a0a;  font-size: 14px; font-weight: 400; line-height: 171%; padding: 0 10px 0 10px; padding-bottom: 10px; text-align: center; white-space: nowrap; word-break: break-word; word-wrap: break-word;"><span style="color: #929292;  font-size: 12px; font-weight: 400; line-height: 140%;">Цена, ₽</span><br>'.$prod['priceForOne'].'</td><td valign="middle" class="table-cart__num" style="Margin: 0; border-collapse: collapse !important; color: #0a0a0a;  font-size: 14px; font-weight: 400; line-height: 171%; padding: 0 10px 0 10px; padding-bottom: 10px; text-align: center; white-space: nowrap; word-break: break-word; word-wrap: break-word;"><span style="color: #929292;  font-size: 12px; font-weight: 400; line-height: 140%;">Кол-во</span><br>'.$prod['qty'].'</td><td valign="middle" class="table-cart__num" style="Margin: 0; border-collapse: collapse !important; color: #0a0a0a;  font-size: 14px; font-weight: 400; line-height: 171%; padding: 0 10px 0 10px; padding-bottom: 10px; text-align: center; white-space: nowrap; word-break: break-word; word-wrap: break-word;"><span style="color: #929292;  font-size: 12px; font-weight: 400; line-height: 140%;">Итого, ₽</span><br>'.$prod['sum'].'</td></tr></table></td></tr><tr style="mso-hide: all;line-height:0;font-size:0"><td class="expander" height="0" style="-moz-hyphens: auto; -webkit-hyphens: auto; Margin: 0; border-collapse: collapse !important;  font-size: 16px; hyphens: auto; line-height: 0; padding: 0; visibility: hidden; word-break: break-word; word-wrap: break-word;">                                                                                                                                                                                         </td></tr></table></td></tr></table></td></tr>';
		$productsRows .= '</tr>';

		}
		$comment = "";
		if ( isset($_POST['comment']) && strlen(trim($_POST['comment']) > 2)) {
			$comment = '<tr><td valign="top" class="table-order__head" style="Margin: 0; border-collapse: collapse !important; direction: ltr; display: inline-block;  font-size: 0; padding: 0; padding-bottom: 10px; padding-right: 20px; word-break: break-word; word-wrap: break-word;"><table align="left" border="0" cellpadding="0" cellspacing="0" role="presentation" width="100%" style="border-collapse: collapse; border-spacing: 0; max-width: 120px; mso-cellspacing: 0; mso-padding-alt: 0;"><tbody><tr><td class="table-order__name" style="Margin: 0; border-collapse: collapse !important; color: #929292;  font-size: 16px; font-weight: 400; line-height: 150%; padding: 0; white-space: nowrap; word-break: break-word; word-wrap: break-word;">Комментарий:</td></tr><tr style="mso-hide: all;line-height:0;font-size:0"><td class="expander" height="0" style="-moz-hyphens: auto; -webkit-hyphens: auto; Margin: 0; border-collapse: collapse !important;  font-size: 16px; hyphens: auto; line-height: 0; padding: 0; visibility: hidden; word-break: break-word; word-wrap: break-word;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td></tr></tbody></table></td><td valign="top" class="table-order__content" style="Margin: 0; border-collapse: collapse !important; direction: ltr; display: inline-block;  font-size: 0; padding: 0; padding-bottom: 10px; word-break: break-word; word-wrap: break-word;"><table align="left" border="0" cellpadding="0" cellspacing="0" role="presentation" width="100%" style="border-collapse: collapse; border-spacing: 0; max-width: 420px; mso-cellspacing: 0; mso-padding-alt: 0;"><tbody><tr><td class="table-order__text" style="Margin: 0; border-collapse: collapse !important; color: #0a0a0a;  font-size: 16px; font-weight: 400; line-height: 150%; padding: 0; word-break: break-word; word-wrap: break-word;">'. $_POST['comment'].'</td></tr></tbody></table></td></tr>';
		}

		$address = "";
		if (intval($_POST['deliveryType']) == 1) {
			$address = $_POST['deliveryPickupPointName']. ".";
			if (isset($_POST['deliveryPickupPointMsg'])) {
				$address .= "<br>".$_POST['deliveryPickupPointMsg'];
			}
		}else{
			$city = preg_replace('/\s*\([^)]+\)/', '', $_POST['deliveryCity']);
			$address = $_POST['deliveryCityPostalCode'] . ", " . $city . ", " . $_POST['deliveryAddressStreet'] . ", ". $_POST['deliveryAddressHouse'];
			if (isset($_POST['deliveryAddressRoom'])) {
				$address .= ", ".$_POST['deliveryAddressRoom']. ".";
			}
		}

		$userContacts = $_POST['userName'] . " " . $_POST['userPhone'] . " ". $_POST['userEmail'];
		if (isset($_POST['userNameSecond'])) {
				$userContacts = $_POST['userNameSecond'] . " " . $_POST['userPhoneSecond'] . " ". $_POST['userEmail'];

		}
		$userType = $_POST['userType'] == '1' ? "Банковской картой" : "Безналичная оплата юридическим лицом";
		if ($_POST['userType'] == '2') {
			$userType .= "<br>" . $_POST['userCompanyName'] . " (ИНН " . $_POST['userCompanyInn'] .")";
		}
		// Заменяем плейсхолдеры в шаблоне
		$replacements = [
		'{%ORDER_ID%}' => "VP".strval($order_id),
		'{%ORDER_ID_DESC%}' => $_POST['userType'] == '2' ? 'Счёт пришлём на ваш email.' : "",
		'{%ORDER_DATE%}' => date('d.m.Y'),
		'{%YEAR%}' => date('Y'),
		'{%DELIVERY_TYPE_DESC%}' => intval($_POST['deliveryType']) == 1 ? "Пункт выдачи СДЭК." : "Курьерская доставка по адресу.",
		'{%DELIVERY_ADDRESS%}' => $address,
		'{%USER_CONTACTS%}' => $userContacts,
		'{%USER_TYPE%}' => $userType,
		'{%TOTAL_WEIGHT%}' => $_POST['weightTotal'],


		
		'{%PRODUCTS_ROWS%}' => $productsRows,
		'{%PRODUCTS_COUNT%}' => count($_POST['products']),


		'{%SUM_PRODUCTS%}' => $_POST['sumProducts'],
		'{%SUM_DELIVERY%}' => $_POST['sumDelivery'],
		'{%SUM_TOTAL%}' => $_POST['sumTotal'],
		'{%USER_NAME%}' => htmlspecialchars($_POST['userName']),
		'{%USER_PHONE%}' => htmlspecialchars($_POST['userPhone']),
		'{%USER_EMAIL%}' => htmlspecialchars($_POST['userEmail']),
		'{%COMMENT%}' => $comment,
		'{%COUPON%}'=> $_POST['coupon_amount']? '<tr>
		                          <td align="right" class="es-m-txt-l es-m-p15b" style="padding:0;Margin:0;padding-bottom:15px"><h3 style="Margin:0;font-family:arial, `helvetica neue`, helvetica, sans-serif;mso-line-height-rule:exactly;letter-spacing:0;font-size:16px;font-style:normal;font-weight:normal;color:#000000">Скидка:</h3></td>
		                          <td align="right" class="mob-prs4 d-prs0 es-m-p15r es-m-p15b" style="padding:0;Margin:0;width:29%;padding-bottom:15px;padding-right:20px"><h3 style="Margin:0;font-family:arial, `helvetica neue`, helvetica, sans-serif;mso-line-height-rule:exactly;letter-spacing:0;font-size:16px;font-style:normal;font-weight:normal;color:#000000">'.$_POST['coupon_amount']. ($_POST['coupon_amount_type']=='percent'?' %':" ₽").' </h3></td>
		                         </tr>':"",
		];
		
		$emailBody = str_replace(array_keys($replacements), array_values($replacements), $template);

		$email = new PHPMailer();
		$email->SMTPDebug = 0; // Enable verbose debug output
		$email->isSMTP();  // Set mailer to use SMTP
		$email->Host = 'mail.hostland.ru';// Specify main and backup SMTP servers
		$email->SMTPAuth = true;   // Enable SMTP authentication
		$email->Username = "info@vanpak.ru"; // SMTP username
		$email->Password = 'One79Man08';// SMTP password
		$email->Port = 465;
		$email->SMTPSecure = "ssl";
		$email->From  = "info@vanpak.ru";
		$email->FromName  = 'vanpak.ru';
		$email->Subject   = 'Заказ № VP' . strval($order_id) . ' на сайте vanpak.ru';
		$email->addAddress($_POST['userEmail']);
		$email->addAddress('info@vanpak.ru');
		$email->addAddress('info@eicom.ru');


		$email->IsHTML(true);
		$email->CharSet = 'UTF-8';
		$email->Body = $emailBody;
		$email->Send(); 
		unset($email);


    if(!empty($_POST['products'])){
        //maharram start send email from site to dashamail
    
         $dashaURL = 'https://api.dashamail.com/?method=lists.add_member&list_id=296285&merge_1='.urlencode($_POST['userName']).'&email=' .$_POST['userEmail'] . '&api_key=17dd9c336b6e69e66eabcd66dd4f2392&format=json';
        $curl = curl_init();
        curl_setopt($curl, CURLOPT_URL, $dashaURL);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, TRUE);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
        $resultJson = curl_exec($curl);
        curl_close($curl);
        $resultArray = json_decode($resultJson, true);

        if ($resultArray['response']["msg"]['err_code'] != 7 && $resultArray['response']["msg"]['err_code'] != 0) {
				$email = new PHPMailer();
				$email->SMTPDebug = 0; // Enable verbose debug output
				$email->isSMTP();  // Set mailer to use SMTP
				$email->Host = 'mail.hostland.ru';// Specify main and backup SMTP servers
				$email->SMTPAuth = true;   // Enable SMTP authentication
				$email->Username = "info@vanpak.ru"; // SMTP username
				$email->Password = 'One79Man08';// SMTP password
				$email->Port = 465;
				$email->SMTPSecure = "ssl";
				$email->From  = "info@vanpak.ru";
				$email->FromName  = 'vanpak.ru';
				$email->Subject   = 'Ошибка передачи адреса '.$_POST['userEmail'].' в dashamail';
				$email->Body = 'Адрес '.$_POST['userEmail'].' НЕ передан в dashamail; текст ошибки: ' . $resultArray['response']["msg"]["text"] . "; ссылка на запроса: " . $dashaURL . "\r\n" .$resultJson;
      
            $email->CharSet = 'UTF-8';
            $email->AddAddress("info@vanpak.ru");

            $email->Send();
            unset($email);
        }
        //maharram end send email from site to dashamail    

    }

// exit();
		$res = ['status'=>'ok'];


		$crm_link = 'https://crm.eicom.ru/api_vanpak/individual/invoice.add.php?key=d4fdf6e3-52ef-4017-a33f-bc56f6afca26&id=VP' . strval($order_id) ;
		if ($_POST['userType'] == '2') {
			$crm_link = 'https://crm.eicom.ru/api_vanpak/company/invoice.add.php?key=d4fdf6e3-52ef-4017-a33f-bc56f6afca26&id=VP' . strval($order_id) ;

		} 

			$arrContextOptions=array(
	        "ssl"=>array(
	                "verify_peer"=>false,
	                "verify_peer_name"=>false,
	        ),
	);
		$res = json_decode(
		          file_get_contents($crm_link, false, stream_context_create($arrContextOptions)),
		          true
		      );
		$log = date("Y-m-d H:i:s") . " ".$crm_link."\r\n";

		file_put_contents("makeOrder.log", $log . json_encode($res) . "\r\n"  ,FILE_APPEND);

	   if (isset($res['message'])) {
         $messageArray = explode(' ',$res['message']);
         $crm_order_id = $messageArray[count($messageArray)-1];
         if (intval($crm_order_id)>0) {
         	$db->query('UPDATE `orders` SET crm_order_id=?i WHERE id=?i',intval($crm_order_id),$order_id);

         }
     }


		echo json_encode(['success' => true, 'message' => 'Order saved successfully', 'order_id' => $order_id], JSON_UNESCAPED_UNICODE);
	} else {
		echo json_encode(['success' => false, 'error' => 'Failed to save order'], JSON_UNESCAPED_UNICODE);
	}
	
} catch (Exception $e) {
	echo json_encode(['success' => false, 'error' => $e->getMessage()],JSON_UNESCAPED_UNICODE);
}

?>