<?php
if( ! ini_get('date.timezone') )
{
    date_default_timezone_set('GMT');
}

session_start();

require_once("../config.php");
require_once("../functions.php");

if (!empty($_SESSION['login']) and !empty($_SESSION['password']))
{
	$myrow = $db->getRow("SELECT id,avatar FROM users WHERE login = ?s AND password = ?s", $_SESSION['login'], $_SESSION['password']); 
}


if (!isset($myrow['avatar']) or $myrow['avatar']=='') {
	include_once 'template/top.php';
	include_once 'template/login.php';
}
else
{
	include_once 'template/top.php';
	include_once 'template/header.php';
	$orders = $db->getAll("SELECT * FROM `orders` ORDER by `date` DESC");
	
	?>
	
	
	<body> 
	<table id="grid-basic"><thead><tr><th>ID</th><th>Компания</th><th>Email</th><th>Телефон</th><th>Товары</th><th>Текст</th><th>Файл</th><th>IP</th><th>Дата</th></tr></thead>
	<?php
		foreach($orders as $order){
    		$orderProds = $db->getAll("SELECT * FROM order_prods WHERE order_id=?i", $order['id']);
			$prodsText = "<ul>";
        
	        foreach ($orderProds as $k => $item) {
	            $prodsText .="<li>".($k+1).") ".$item['article']. ' '.$item['price'].' ₽ x ' . $item['qty'].'шт = ' . $item['sum']." ₽</li>";
	        }
	        $prodsText .= "</ul>";

			echo "<tr><td>$order[id]</td><td>$order[name]</td><td>$order[email]</td><td>$order[phone]</td><td>$prodsText</td><td>$order[text]</td><td>".($order['file'] ? "<a href='/order_files/{$order['id']}/{$order['file']}' download>$order[file]</a>" : " - ")."</td><td>$order[ip]</td><td>$order[date]</td></tr>";
		}

	?>
	</table>

	</body>
	
	<?php
}
?>