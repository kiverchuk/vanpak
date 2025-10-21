<?php
if (! ini_get('date.timezone')) {
   date_default_timezone_set('GMT');
}

session_start();

require_once("../config.php");
require_once("../functions.php");

if (!empty($_SESSION['login']) and !empty($_SESSION['password'])) {
   $myrow = $db->getRow("SELECT id,avatar FROM users WHERE login = ?s AND password = ?s", $_SESSION['login'], $_SESSION['password']);
}


if (!isset($myrow['avatar']) or $myrow['avatar'] == '') {
   include_once 'template/top.php';
   include_once 'template/login.php';
} else {
   include_once 'template/top.php';
   include_once 'template/header.php';
   $callbacks = $db->getAll("SELECT * FROM `order-juridical` ORDER by `order_date` DESC");

?>



   <!-- order_email, 
            order_name, 
            order_inn, 
            order_tel, 
            order_type, 
            order_adres, 
            order_items,
            order_date -->

   <body>
      <table id="grid-basic">
         <thead>
            <tr>
               <th>ID</th>
               <th>Почта</th>
               <th>ИНН</th>
               <th>Телефон</th>
               <th>Тип</th>
               <th>Дата</th>
               <th>Товары</th>
               <th>Адрес</th>
               <th>Тип доставки</th>
               <th>Сумма</th>
               <th>Стоимость доставки</th>
            </tr>
         </thead>
         <?php
         foreach ($callbacks as $callback) {
            $jsonString = $callback['order_items'];

            // Декодируем строку JSON
            $dataArray = json_decode($jsonString, true);





            echo "<tr>
  <td>$callback[order_id]</td>
  <td>$callback[order_email]</td>
  <td>$callback[order_inn]</td>
  <td>$callback[order_tel]</td>
  <td>$callback[order_type]</td>
  <td>$callback[order_date]</td>
  <td>$dataArray</td>
  <td>$callback[order_adres]</td>
  <td>$callback[delivery]</td>
  <td>$callback[totalOrderSum]</td>
  <td>$callback[deliveryPrice]</td>
</tr>";
         }

         ?>
      </table>

   </body>

<?php
}
?>