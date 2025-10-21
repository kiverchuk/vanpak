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
   ///////////////////////////////////////////////
   /////////////добавление новости////////////////
   ///////////////////////////////////////////////

   if (isset($_POST) && isset($_POST['staff_checkbox'])) {
      $staff_id = intval($_POST['staff_id']);
      $new_value = $_POST['staff_sorted'];
      $new_value_sort = isset($_POST['staff_sort']) ? $_POST['staff_sort'] : '';
      $new_value_quantity = $_POST['staff_quantity'];
      $new_value_price1 = $_POST['staff_price1'];
      $new_value_grad1 = $_POST['staff_grad1'];
      $new_value_price2 = $_POST['staff_price2'];
      $new_value_grad2 = $_POST['staff_grad2'];
      $new_value_price3 = $_POST['staff_price3'];
      $new_value_grad3 = $_POST['staff_grad3'];
      $new_value_price4 = $_POST['staff_price4'];
      $new_value_grad4 = $_POST['staff_grad4'];

      $query = $db->parse("UPDATE product SET staff_sorted = ?s, staff_sort = ?s,staff_quantity = ?s, staff_price1 = ?s,staff_grad1 = ?s, staff_price2 = ?s,staff_grad2 = ?s, staff_price3 = ?s,staff_grad3 = ?s, staff_price4 = ?s,staff_grad4 = ?s  WHERE staff_id = ?i", $new_value, $new_value_sort, $new_value_quantity, $new_value_price1, $new_value_grad1, $new_value_price2, $new_value_grad2, $new_value_price3, $new_value_grad3, $new_value_price4, $new_value_grad4, $staff_id);

      if ($db->query($query)) {
         $_SESSION['message'] = "Запись успешно обновлена.";
      } else {
         $_SESSION['message'] = "Ошибка обновления записи.";
      }
   }

   // if (isset($_POST) && isset($_POST['staff_checkbox'])) {
   //    $staff_id = intval($_POST['staff_id']);
   //    $new_value = $_POST['staff_sort'];

   //    $query = $db->parse("UPDATE product SET staff_sort = ?s WHERE staff_id = ?i", $new_value, $staff_id);

   //    if ($db->query($query)) {
   //       $_SESSION['message'] = "Запись успешно обновлена.";
   //    } else {
   //       $_SESSION['message'] = "Ошибка обновления записи.";
   //    }
   // }

   if (isset($_POST) && isset($_POST['submit_add'])) {
      $date = $_POST['date'] ? $_POST['date'] : date("Y-m=d H:i:s", time());


      $act = $_POST['staff_id'] ? "UPDATE" : "INSERT INTO";
      $where = $_POST['staff_id'] ? $db->parse(" WHERE staff_id = ?i", $_POST['staff_id']) : "";

      $slug = $_POST['staff_slug'] ? translitIt($_POST['staff_slug']) : translitIt(strtolower($_POST['name']));

      //проверяем, нет ли уже новости с таким slug чтобы не допустить повтора
      if ($db->getRow("SELECT staff_id FROM staff WHERE staff_slug = ?s AND staff_id !=?s", $slug, $_POST['staff_id'])) {

         $_SESSION['message'] = "Новость с таким URI уже есть.";
         $edit_staff = array("staff_title" => $_POST['name'],  "staff_dob" => $_POST['staff_dob'], "staff_quantity" => $_POST['staff_quantity'], "staff_short" => $_POST['staff_short'], "staff_hashtag" => $_POST['staff_hashtag'], "staff_mail" => $_POST['staff_mail'], "staff_cat" => $_POST['staff_cat'], "staff_video" => $_POST['staff_video'], "staff_sort" => $_POST['staff_sort'], "staff_sorted" => $_POST['staff_sorted'], "staff_price1" => $_POST['staff_price1'], "staff_grad1" => $_POST['staff_grad1'], "staff_price2" => $_POST['staff_price2'], "staff_grad2" => $_POST['staff_grad2'], "staff_price3" => $_POST['staff_price3'], "staff_grad3" => $_POST['staff_grad3'], "staff_price4" => $_POST['staff_price4'], "staff_grad4" => $_POST['staff_grad4'], "staff_slider" => $_POST['staff_slider'], "staff_post" => $_POST['staff_post'], "staff_incline" => $_POST['staff_incline'], "staff_size" => $_POST['staff_size'], "staff_weight" => $_POST['staff_weight'],  "staff_series" => $_POST['staff_series'], "staff_series_all" => $_POST['staff_series_all'], "staff_slug" => $_POST['staff_slug'], "staff_date" => $date, "staff_preview" => $_FILES['preview']['name'] ? $_FILES['preview']['name'] : $_POST['staff_preview'], "staff_preview2" => $_FILES['preview']['name'] ? $_FILES['preview']['name'] : $_POST['staff_preview2'], "staff_old_price" => $_POST['old_price'], "staff_discount_price" => $_POST['discount_price']);
      } else {


         $preview_filename1 = isset($_FILES['preview1']['name']) && !empty($_FILES['preview1']['name']) ? $_FILES['preview1']['name'] : $_POST['staff_preview'];
         $preview_filename2 = isset($_FILES['preview2']['name']) && !empty($_FILES['preview2']['name']) ? $_FILES['preview2']['name'] : $_POST['staff_preview2'];
         $preview_filename3 = isset($_FILES['preview3']['name']) && !empty($_FILES['preview3']['name']) ? $_FILES['preview3']['name'] : $_POST['staff_preview3'];
         $preview_filename4 = isset($_FILES['preview4']['name']) && !empty($_FILES['preview4']['name']) ? $_FILES['preview4']['name'] : $_POST['staff_preview4'];
         $preview_filename5 = isset($_FILES['preview5']['name']) && !empty($_FILES['preview5']['name']) ? $_FILES['preview5']['name'] : $_POST['staff_preview5'];
         $preview_filename6 = isset($_FILES['preview6']['name']) && !empty($_FILES['preview6']['name']) ? $_FILES['preview6']['name'] : $_POST['staff_preview6'];
         $preview_filename7 = isset($_FILES['preview7']['name']) && !empty($_FILES['preview7']['name']) ? $_FILES['preview7']['name'] : $_POST['staff_preview7'];


         $active = ($act == "INSERT INTO" ? 1 : (int)isset($_POST['active']));
         $query = $db->parse("$act product SET staff_title = ?s, staff_post = ?s,staff_quantity = ?s,staff_short = ?s,staff_hashtag = ?s, staff_incline = ?s,staff_size = ?s,staff_weight = ?s,staff_series = ?s,staff_series_all = ?s,  staff_dob = ?s,  staff_mail = ?s, staff_cat = ?s,staff_video = ?s,staff_sort = ?s,staff_sorted = ?s,staff_price1 = ?s,staff_grad1 = ?s,staff_price2 = ?s,staff_grad2 = ?s,staff_price3 = ?s,staff_grad3 = ?s,staff_price4 = ?s,staff_grad4 = ?s, staff_slider = ?s, staff_meta_keywords = ?s, staff_meta_description = ?s, staff_description = ?s,staff_info = ?s, staff_meta_title = ?s, staff_date = ?s, staff_preview = ?s,staff_preview2 = ?s,staff_preview3 = ?s,staff_preview4 = ?s,staff_preview5 = ?s,staff_preview6 = ?s,staff_preview7 = ?s, staff_slug = ?s $where", $_POST['name'], $_POST['staff_post'], $_POST['staff_quantity'], $_POST['staff_short'], $_POST['staff_hashtag'], $_POST['staff_incline'], $_POST['staff_size'], $_POST['staff_weight'], $_POST['staff_series'], $_POST['staff_series_all'], $_POST['staff_dob'],  $_POST['staff_mail'], $_POST['staff_cat'], $_POST['staff_video'], $_POST['staff_sort'], $_POST['staff_sorted'], $_POST['staff_price1'], $_POST['staff_grad1'], $_POST['staff_price2'], $_POST['staff_grad2'], $_POST['staff_price3'], $_POST['staff_grad3'], $_POST['staff_price4'], $_POST['staff_grad4'], $_POST['staff_slider'], $_POST['staff_meta_keywords'], $_POST['staff_meta_description'], $_POST['staff_description'], $_POST['staff_info'], $_POST['staff_meta_title'], $date,  $preview_filename1, $preview_filename2, $preview_filename3, $preview_filename4, $preview_filename5, $preview_filename6, $preview_filename7, $slug);




         $staff_id = (isset($_POST['staff_id']) && $_POST['staff_id']) ? $_POST['staff_id'] : $db->insertId();
         $uploadfile = $_SERVER['DOCUMENT_ROOT'] . "/img/product/water-activated/$staff_id-" . basename($_FILES['preview1']['name']);
         $uploadfile2 = $_SERVER['DOCUMENT_ROOT'] . "/img/product/water-activated/$staff_id-" . basename($_FILES['preview2']['name']);
         $uploadfile3 = $_SERVER['DOCUMENT_ROOT'] . "/img/product/water-activated/$staff_id-" . basename($_FILES['preview3']['name']);
         $uploadfile4 = $_SERVER['DOCUMENT_ROOT'] . "/img/product/water-activated/$staff_id-" . basename($_FILES['preview4']['name']);
         $uploadfile5 = $_SERVER['DOCUMENT_ROOT'] . "/img/product/water-activated/$staff_id-" . basename($_FILES['preview5']['name']);
         $uploadfile6 = $_SERVER['DOCUMENT_ROOT'] . "/img/product/water-activated/$staff_id-" . basename($_FILES['preview6']['name']);
         $uploadfile7 = $_SERVER['DOCUMENT_ROOT'] . "/img/product/water-activated/$staff_id-" . basename($_FILES['preview7']['name']);
         // Загрузка первого файла
         if ($_FILES['preview1']) {
            // Копируем файл из каталога для временного хранения файлов:
            move_uploaded_file($_FILES['preview1']['tmp_name'], $uploadfile);
         }
         if ($_FILES['preview2']) {
            // Копируем файл из каталога для временного хранения файлов:
            move_uploaded_file($_FILES['preview2']['tmp_name'], $uploadfile2);
         }
         if ($_FILES['preview3']) {
            // Копируем файл из каталога для временного хранения файлов:
            move_uploaded_file($_FILES['preview3']['tmp_name'], $uploadfile3);
         }
         if ($_FILES['preview4']) {
            // Копируем файл из каталога для временного хранения файлов:
            move_uploaded_file($_FILES['preview4']['tmp_name'], $uploadfile4);
         }
         if ($_FILES['preview5']) {
            // Копируем файл из каталога для временного хранения файлов:
            move_uploaded_file($_FILES['preview5']['tmp_name'], $uploadfile5);
         }
         if ($_FILES['preview6']) {
            // Копируем файл из каталога для временного хранения файлов:
            move_uploaded_file($_FILES['preview6']['tmp_name'], $uploadfile6);
         }
         if ($_FILES['preview7']) {
            // Копируем файл из каталога для временного хранения файлов:
            move_uploaded_file($_FILES['preview7']['tmp_name'], $uploadfile7);
         }

         header("location: /admin/product.php");

         if ($db->query($query)) {
            $_SESSION['message'] = "Новость успешно " . ($_POST['staff_id'] ? "отредактирована" : "добавлена");
         } else {
            $_SESSION['message'] = "Ошибка: " . $db->error; // вывод ошибки запроса
         }
      }
   }
   //////Удаление новости
   if (isset($_POST['submit_delete']) && is_numeric($_POST['staff_id'])) {
      $db->query("DELETE FROM product WHERE staff_id = ?i", $_POST['staff_id']);
      header("location: /admin/product.php");
   }
   //редактирование новости
   if (isset($_POST['go_edit']) && is_numeric($_POST['staff_id'])) {
      $edit_staff = $db->getRow("SELECT * FROM product WHERE staff_id = ?i", $_POST['staff_id']);
   }

   include_once 'template/top.php';
   include_once 'template/header.php';

   $staff = $db->getAll("SELECT * FROM product ORDER BY staff_date DESC");
?>

   <body>


      <form style="width: 95%; margin-bottom: 15px; margin-left: 20px; margin-top: 15px" action="/admin/product.php" method="post" enctype="multipart/form-data" class="main">
         <?php
         if (isset($_SESSION['message']) && $_SESSION['message']) {
            echo "<p style='color:red;'>" . $_SESSION['message'] . "</p>";
            unset($_SESSION['message']);
         }
         ?>
         <h1>Водоактивируемая клейкая лента</h1>
         <fieldset style="display: none;" id="user-details">

            <table>
               <tr>
                  <td><label for="name">Название:</label></td>
                  <td><input type="text" class="form-name" name="name" value="<?php echo (isset($edit_staff) ? $edit_staff['staff_title'] : ""); ?>" required style="width:600px;" /> </td>
               </tr>

               <tr>
                  <td><label for="name">Название карточки в разделе:</label></td>
                  <td><input type="text" name="staff_short" value="<?php echo (isset($edit_staff) ? $edit_staff['staff_short'] : ""); ?>" style="width:600px;" /> </td>
               </tr>

               <table>
                  <tr>
                     <td><label for="name">Личный хештег:</label></td>
                     <td><input type="text" name="staff_hashtag" value="<?php echo (isset($edit_staff) ? $edit_staff['staff_hashtag'] : ""); ?>" style="width:600px;" /> </td>
                  </tr>

                  <table>

                     <table>
                        <tr>
                           <td><label for="name">Личный цвет:</label></td>
                           <td><input type="text" name="staff_incline" value="<?php echo (isset($edit_staff) ? $edit_staff['staff_incline'] : ""); ?>" style="width:600px;" /> </td>
                        </tr>
                        <table>
                           <tr>
                              <td><label for="name">Личный размер:</label></td>
                              <td><input type="text" name="staff_size" value="<?php echo (isset($edit_staff) ? $edit_staff['staff_size'] : ""); ?>" style="width:600px;" /> </td>
                           </tr>

                           <table>
                              <tr>
                                 <td><label for="name">Личная серия:</label></td>
                                 <td><input type="text" name="staff_series" value="<?php echo (isset($edit_staff) ? $edit_staff['staff_series'] : ""); ?>" style="width:600px;" /> </td>
                              </tr>

                              <table>

                                 <tr >
                                    <td><label for="name">Цена от:</label></td>
                                    <td><input type="text" name="staff_post" value="<?php echo (isset($edit_staff) ? $edit_staff['staff_post'] : ""); ?>" style="width:600px;" /> </td>
                                 </tr>
                                 <table>
                                    <tr>
                                       <td><label for="name">Активность:</label></td>
                                       <td>
                                          <select name="staff_sort" style="width:600px;">
                                             <option value="1" <?php echo (isset($edit_staff) && $edit_staff['staff_sort'] == '1') ? ' selected' : ''; ?>>В наличии</option>
                                             <option value="0" <?php echo (isset($edit_staff) && $edit_staff['staff_sort'] == '0') ? ' selected' : ''; ?>>Нет в наличии</option>

                                          </select>
                                       </td>
                                    </tr>

                                    <table>
                                       <tr>
                                          <td><label for="name">Размеры:</label></td>
                                          <td><input style="display: none" class="size-father" type="text" name="staff_dob" value="<?php echo (isset($edit_staff) ? $edit_staff['staff_dob'] : ""); ?>" style="width:600px;" /> </td>
                                       </tr>
                                       <table>
                                          <tr>
                                             <div>
                                                <div class="size-inputs"><input placeholder="размер" type="text">
                                                </div>
                                                <div class="size-inputs"><input placeholder="размер" type="text">
                                                </div>
                                                <div class="size-inputs"><input placeholder="размер" type="text">
                                                </div>
                                                <div class="size-inputs"><input placeholder="размер" type="text">
                                                </div>
                                                <div class="size-inputs"><input placeholder="размер" type="text">
                                                </div>
                                                <div class="size-inputs"><input placeholder="размер" type="text">
                                                </div>
                                                <div class="size-inputs"><input placeholder="размер" type="text">
                                                </div>
                                                <div class="size-inputs"><input placeholder="размер" type="text">
                                                </div>
                                             </div>
                                          </tr>
                                          <table>
                                             <tr>
                                                <td><label for="name">Серии:</label></td>
                                                <td><input style="display: none" class="series-father" type="text" name="staff_series_all" value="<?php echo (isset($edit_staff) ? $edit_staff['staff_series_all'] : ""); ?>" style="width:600px;" /> </td>
                                             </tr>
                                             <table>
                                                <tr>
                                                   <div>
                                                      <div class="series-inputs"><input placeholder="название серии" type="text">
                                                      </div>
                                                      <div class="series-inputs"><input placeholder="название серии" type="text">
                                                      </div>
                                                      <div class="series-inputs"><input placeholder="название серии" type="text">
                                                      </div>
                                                      <div class="series-inputs"><input placeholder="название серии" type="text">
                                                      </div>
                                                      <div class="series-inputs"><input placeholder="название серии" type="text">
                                                      </div>
                                                   </div>
                                                </tr>

                                                <table>
                                                   <tr>
                                                      <td><label for="name">Цвета:</label></td>

                                                      <td><input style="display: none" class="color-father" type="text" name="staff_mail" value="<?php echo (isset($edit_staff) ? $edit_staff['staff_mail'] : ""); ?>" style="width:600px;" /> </td>

                                                   </tr>
                                                   <table>
                                                      <tr>
                                                         <div>
                                                            <div class="color-inputs"><input placeholder="название" type="text"><input placeholder="hex" type="text"></div>
                                                            <div class="color-inputs"><input placeholder="название" type="text"><input placeholder="hex" type="text"></div>
                                                            <div class="color-inputs"><input placeholder="название" type="text"><input placeholder="hex" type="text"></div>
                                                            <div class="color-inputs"><input placeholder="название" type="text"><input placeholder="hex" type="text"></div>
                                                            <div class="color-inputs"><input placeholder="название" type="text"><input placeholder="hex" type="text"></div>
                                                         </div>
                                                      </tr>

                                                      <table>


                                                         <tr>
                                                            <td><label for="name">Показывать в слайдере:</label></td>
                                                            <td>
                                                               <select name="staff_slider" style="width:600px;">
                                                                  <option value="1" <?php echo (isset($edit_staff) && $edit_staff['staff_slider'] == '1') ? ' selected' : ''; ?>>Да</option>
                                                                  <option value="2" <?php echo (isset($edit_staff) && $edit_staff['staff_slider'] == '2') ? ' selected' : ''; ?>>Нет</option>
                                                               </select>
                                                            </td>
                                                         </tr>

                                                         <tr>
                                                            <td><label for="name">Вес:</label></td>
                                                            <td><input type="text" name="staff_weight" value="<?php echo (isset($edit_staff) ? $edit_staff['staff_weight'] : ""); ?>" style="width:600px;" /></td>
                                                         </tr>
                                                         <tr>
                                                            <td><label for="name">Артикул:</label></td>
                                                            <td><input type="text" name="staff_slug" value="<?php echo (isset($edit_staff) ? $edit_staff['staff_slug'] : ""); ?>" style="width:600px;" /></td>
                                                         </tr>
                                                         <tr>
                                                            <td><label for="name">Количество:</label></td>
                                                            <td><input type="text" name="staff_quantity" value="<?php echo (isset($edit_staff) ? $edit_staff['staff_quantity'] : ""); ?>" style="width:600px;" /></td>
                                                         </tr>
                                                         <tr>
                                                            <td><label for="name">Цена 1:</label></td>
                                                            <td><input type="text" name="staff_price1" value="<?php echo (isset($edit_staff) ? $edit_staff['staff_price1'] : ""); ?>" style="width:600px;" /></td>
                                                         </tr>
                                                         <tr>
                                                            <td><label for="name">Градация 1:</label></td>
                                                            <td><input type="text" name="staff_grad1" value="<?php echo (isset($edit_staff) ? $edit_staff['staff_grad1'] : ""); ?>" style="width:600px;" /></td>
                                                         </tr>
                                                         <tr>
                                                            <td><label for="name">Цена 2:</label></td>
                                                            <td><input type="text" name="staff_price2" value="<?php echo (isset($edit_staff) ? $edit_staff['staff_price2'] : ""); ?>" style="width:600px;" /></td>
                                                         </tr>
                                                         <tr>
                                                            <td><label for="name">Градация 2:</label></td>
                                                            <td><input type="text" name="staff_grad2" value="<?php echo (isset($edit_staff) ? $edit_staff['staff_grad2'] : ""); ?>" style="width:600px;" /></td>
                                                         </tr>
                                                         <tr>
                                                            <td><label for="name">Цена 3:</label></td>
                                                            <td><input type="text" name="staff_price3" value="<?php echo (isset($edit_staff) ? $edit_staff['staff_price3'] : ""); ?>" style="width:600px;" /></td>
                                                         </tr>
                                                         <tr>
                                                            <td><label for="name">Градация 3:</label></td>
                                                            <td><input type="text" name="staff_grad3" value="<?php echo (isset($edit_staff) ? $edit_staff['staff_grad3'] : ""); ?>" style="width:600px;" /></td>
                                                         </tr>
                                                         <tr>
                                                            <td><label for="name">Цена 4:</label></td>
                                                            <td><input type="text" name="staff_price4" value="<?php echo (isset($edit_staff) ? $edit_staff['staff_price4'] : ""); ?>" style="width:600px;" /></td>
                                                         </tr>
                                                         <tr>
                                                            <td><label for="name">Градация 4:</label></td>
                                                            <td><input type="text" name="staff_grad4" value="<?php echo (isset($edit_staff) ? $edit_staff['staff_grad4'] : ""); ?>" style="width:600px;" /></td>
                                                         </tr>
                                                         <tr>
                                                            <td><label for="name">Сортировка:</label></td>
                                                            <td><input type="text" name="staff_sorted" value="<?php echo (isset($edit_staff) ? $edit_staff['staff_sorted'] : ""); ?>" style="width:600px;" /></td>
                                                         </tr>

                                                         <tr>
                                                            <td><label for="email">Дата публикации:</label></td>
                                                            <td><input id="datetimepicker" type="text" name="date" value="<?php echo (isset($edit_staff) ? $edit_staff['staff_date'] : ""); ?>" /> </td>
                                                         </tr>

                                                         <tr>
                                                            <td><label for="name">Meta Keywords:</label></td>
                                                            <td><input type="text" name="staff_meta_keywords" value="<?php echo (isset($edit_staff) ? $edit_staff['staff_meta_keywords'] : ""); ?>" style="width:600px;" /></td>
                                                         </tr>

                                                         <tr>
                                                            <td><label for="name">Meta Title:</label></td>
                                                            <td><input type="text" name="staff_meta_title" value="<?php echo (isset($edit_staff) ? $edit_staff['staff_meta_title'] : ""); ?>" style="width:600px;" /></td>
                                                         </tr>
                                                         <tr>
                                                            <td><label for="name">3D фото(название папки в img):</label></td>
                                                            <td><input type="text" name="staff_cat" value="<?php echo (isset($edit_staff) ? $edit_staff['staff_cat'] : ""); ?>" style="width:600px;" /></td>
                                                         </tr>

                                                      </table>

                                                      <label for="message">Meta Description:</label>
                                                      <p><textarea name="staff_meta_description" style="width:800px;"><?php echo (isset($edit_staff) ? $edit_staff['staff_meta_description'] : ""); ?></textarea></p>

                                                      <label for="message">Описание товара:</label>
                                                      <p><textarea name="staff_description" style="width:800px;"><?php echo (isset($edit_staff) ? $edit_staff['staff_description'] : ""); ?></textarea></p>

                                                      <label for="message">Нижний блок:</label>
                                                      <p><textarea name="staff_info" style="width:800px;"><?php echo (isset($edit_staff) ? $edit_staff['staff_info'] : ""); ?></textarea></p>

                                                      <label for="message">Превью товара:</label>
                                                      <div style="display: flex; gap: 10px">
                                                         <div>
                                                            <div class="delete-img">удалить</div>
                                                            <div class="hold">
                                                               <img id="blah" src="<?php echo (isset($edit_staff['staff_id']) ? "/img/product/water-activated/{$edit_staff['staff_id']}-{$edit_staff['staff_preview']}" : ""); ?>" alt=" " width="168">
                                                            </div>
                                                            <input id="imgInp1" name="preview1" type="file" value="">

                                                            <input type='hidden' name='staff_id' value='<?php echo (isset($edit_staff) ? $edit_staff['staff_id'] : ""); ?>'>
                                                            <input type='hidden' name='staff_preview' value='<?php echo (isset($edit_staff) ? $edit_staff['staff_preview'] : ""); ?>'>
                                                         </div>
                                                         <div>
                                                            <div class="delete-img">удалить</div>
                                                            <div class="hold">
                                                               <img id="blah2" src="<?php echo (isset($edit_staff['staff_id']) ? "/img/product/water-activated/{$edit_staff['staff_id']}-{$edit_staff['staff_preview2']}" : ""); ?>" alt=" " width="168">
                                                            </div>
                                                            <input id="imgInp2" name="preview2" type="file">

                                                            <input type='hidden' name='staff_id2' value='<?php echo (isset($edit_staff) ? $edit_staff['staff_id2'] : ""); ?>'>
                                                            <input type='hidden' name='staff_preview2' value='<?php echo (isset($edit_staff) ? $edit_staff['staff_preview2'] : ""); ?>'>
                                                         </div>
                                                         <div>
                                                            <div class="delete-img">удалить</div>
                                                            <div class="hold">
                                                               <img id="blah3" src="<?php echo (isset($edit_staff['staff_id']) ? "/img/product/water-activated/{$edit_staff['staff_id']}-{$edit_staff['staff_preview3']}" : ""); ?>" alt=" " width="168">
                                                            </div>
                                                            <input id="imgInp3" name="preview3" type="file">

                                                            <input type='hidden' name='staff_id3' value='<?php echo (isset($edit_staff) ? $edit_staff['staff_id3'] : ""); ?>'>
                                                            <input type='hidden' name='staff_preview3' value='<?php echo (isset($edit_staff) ? $edit_staff['staff_preview3'] : ""); ?>'>
                                                         </div>
                                                         <div>
                                                            <div class="delete-img">удалить</div>
                                                            <div class="hold">
                                                               <img id="blah4" src="<?php echo (isset($edit_staff['staff_id']) ? "/img/product/water-activated/{$edit_staff['staff_id']}-{$edit_staff['staff_preview4']}" : ""); ?>" alt=" " width="168">
                                                            </div>
                                                            <input id="imgInp4" name="preview4" type="file">

                                                            <input type='hidden' name='staff_id4' value='<?php echo (isset($edit_staff) ? $edit_staff['staff_id4'] : ""); ?>'>
                                                            <input type='hidden' name='staff_preview4' value='<?php echo (isset($edit_staff) ? $edit_staff['staff_preview4'] : ""); ?>'>
                                                         </div>
                                                         <div>
                                                            <div class="delete-img">удалить</div>
                                                            <div class="hold">
                                                               <img id="blah5" src="<?php echo (isset($edit_staff['staff_id']) ? "/img/product/water-activated/{$edit_staff['staff_id']}-{$edit_staff['staff_preview5']}" : ""); ?>" alt=" " width="168">
                                                            </div>
                                                            <input id="imgInp5" name="preview5" type="file">

                                                            <input type='hidden' name='staff_id5' value='<?php echo (isset($edit_staff) ? $edit_staff['staff_id5'] : ""); ?>'>
                                                            <input type='hidden' name='staff_preview5' value='<?php echo (isset($edit_staff) ? $edit_staff['staff_preview5'] : ""); ?>'>
                                                         </div>
                                                      </div>
                                                      <br>
                                                      <tr>
                                                         <td><label for="name">Ссылка на видео:</label></td>
                                                         <td><input type="text" name="staff_video" value="<?php echo (isset($edit_staff) ? $edit_staff['staff_video'] : ""); ?>" style="width:600px;" /></td>
                                                      </tr>
                                                      <br>
                                                      <label for="message">Превью видео:</label>
                                                      <div>
                                                         <div class="delete-img">удалить</div>
                                                         <div class="hold">
                                                            <img id="blah7" src="<?php echo (isset($edit_staff['staff_id']) ? "/img/product/water-activated/{$edit_staff['staff_id']}-{$edit_staff['staff_preview7']}" : ""); ?>" alt=" " width="178">
                                                         </div>
                                                         <input id="imgInp7" name="preview7" type="file">

                                                         <input type='hidden' name='staff_id7' value='<?php echo (isset($edit_staff) ? $edit_staff['staff_id7'] : ""); ?>'>
                                                         <input type='hidden' name='staff_preview7' value='<?php echo (isset($edit_staff) ? $edit_staff['staff_preview7'] : ""); ?>'>
                                                      </div>
                                                      <br>
                                                      <label for="message">Превью 3d:</label>
                                                      <div>
                                                         <div class="delete-img">удалить</div>
                                                         <div class="hold">
                                                            <img id="blah6" src="<?php echo (isset($edit_staff['staff_id']) ? "/img/product/water-activated/{$edit_staff['staff_id']}-{$edit_staff['staff_preview6']}" : ""); ?>" alt=" " width="168">
                                                         </div>
                                                         <input id="imgInp6" name="preview6" type="file">

                                                         <input type='hidden' name='staff_id6' value='<?php echo (isset($edit_staff) ? $edit_staff['staff_id6'] : ""); ?>'>
                                                         <input type='hidden' name='staff_preview6' value='<?php echo (isset($edit_staff) ? $edit_staff['staff_preview6'] : ""); ?>'>
                                                      </div>

                                                      <button type="submit" name="submit_add" style="float:right;" />Отправить</button>

         </fieldset><!--end user-details-->
         <button class="form__more">добавить товар</button>

      </form>
      <?php

      if ($staff) {
         printf("<table class='simple-little-table'><thead><tr>
                <th>Активность</th>
                <th>Сортировка</th>
                <th>Название</th>
                <th>Количество</th>
                <th colspan='4'>Градация/цена</th>
                <th>URI</th>
                <th></th>
                <th></th>
                <th></th>
            </tr>
            </thead>");

         foreach ($staff as $staff_element) {
            printf(
               "<tr>
                <td>
                    <form action='/admin/product.php' method='post' style='display:inline;'>
                        <input type='hidden' name='staff_id' value='%d'> 
                        <input type='hidden' name='staff_checkbox' value='%d'> 
                        <input type='checkbox' name='staff_sort' value='1' %s '> 
                </td>
                <td> <input class='input-form-php' type='number' name='staff_sorted' value='%s' min='0' '>  </td>
                <td class='form-rename-fake'>%s</td>
                <td> <input class='input-form-php' type='number' name='staff_quantity' value='%s' min='0' '>  </td>
                <td><input class='input-form-php' type='number' name='staff_grad1' value='%s' min='0' '>
                <input class='input-form-php' type='number' name='staff_price1' value='%s' min='0' '>
                
                </td>
                 <td><input class='input-form-php' type='number' name='staff_grad2' value='%s' min='0' '>
                <input class='input-form-php' type='number' name='staff_price2' value='%s' min='0' '>
                
                </td>
                 <td><input class='input-form-php' type='number' name='staff_grad3' value='%s' min='0' '>
                <input class='input-form-php' type='number' name='staff_price3' value='%s' min='0' '>
                
                </td>
                 <td><input class='input-form-php' type='number' name='staff_grad4' value='%s' min='0' '>
                <input class='input-form-php' type='number' name='staff_price4' value='%s' min='0' '>
                 <button class='button-save' style='display: none' type='submit' class=''>Сохранить</button>
                    </form>
                </td>
               
                
                <td>
                <a target='_blank' href='https://dev.vanpak.ru/products/honeycomb_paper/%s'><img class='icon-form-php' src='/admin/image/link.svg' alt='Удалить'/></a>
                </td>
                <td>
                    <form action='/admin/product.php' method='post'>
                        <button class='form-rename button-form-php' class='' type='submit' name='go_edit'>
                            <img class='icon-form-php' src='/admin/image/change.svg' alt='Редактировать'/>
                        </button>
                        <input type='hidden' name='staff_id' value='%d'>
                    </form>
                </td>
                <td>
                    <form action='/admin/product.php' method='post' onsubmit=\"return confirm('Вы уверены, что хотите удалить этот элемент?');\">
                        <button class='button-form-php' type='submit' name='submit_delete'>
                            <img class='icon-form-php' src='/admin/image/delete.svg' alt='Удалить'/>
                        </button>
                        <input type='hidden' name='staff_id' value='%d'>
                    </form>
                </td>
                 <td>
                        <button class='button-save-fake' type='submit' class=''>Сохранить</button>
                       
                </td>
            </tr>",
               $staff_element['staff_id'],
               $staff_element['staff_id'],
               $staff_element['staff_sort'] ? 'checked' : '', // Checkbox checked if active
               $staff_element['staff_sorted'],
               $staff_element['staff_title'],
               $staff_element['staff_quantity'],
               $staff_element['staff_grad1'],
               $staff_element['staff_price1'],
               $staff_element['staff_grad2'],
               $staff_element['staff_price2'],
               $staff_element['staff_grad3'],
               $staff_element['staff_price3'],
               $staff_element['staff_grad4'],
               $staff_element['staff_price4'],


               $staff_element['staff_slug'],
               $staff_element['staff_id'],
               $staff_element['staff_id']
            );
         }

         printf("</table>");
      }
      ?>
   </body>

   <script>
      const buttonSaveFake = document.querySelectorAll('.button-save-fake');
      const buttonSave = document.querySelectorAll('.button-save');
      const buttonRenameFake = document.querySelectorAll('.form-rename-fake');
      const buttonRename = document.querySelectorAll('.form-rename');

      buttonSaveFake.forEach((item, index) => {
         item.addEventListener('click', e => {
            e.preventDefault();
            buttonSave[index].click();
         })
      })

      buttonRenameFake.forEach((item, index) => {
         item.addEventListener('click', e => {
            e.preventDefault();
            buttonRename[index].click();
         })
      })
   </script>

   <script>
      const formMoreBtn = document.querySelector('.form__more');
      const formName = document.querySelector('.form-name');
      const tableDetails = document.querySelector('#user-details');

      if (formName.value.length) {
         formMoreBtn.style.display = 'none';
         tableDetails.style.display = 'block'
      }

      formMoreBtn.addEventListener('click', e => {
         e.preventDefault()
         formMoreBtn.style.display = 'none';
         tableDetails.style.display = 'block'
      })
   </script>

   <script>
      const sizeInputs = document.querySelectorAll('.size-inputs');
      const sizeFather = document.querySelector('.size-father');

      function startFormatingSize() {
         const arr = sizeFather.value.split(',');
         arr.pop()
         arr.forEach((item, index) => {
            // const colors = item.split('-');
            const inputs = sizeInputs[index * 1].querySelectorAll('input');

            inputs[0].value = item
            // inputs[1].value = sizes[1]
         })
      }
      startFormatingSize()
      sizeInputs.forEach((input) => {
         const inputs = input.querySelectorAll('input');
         inputs.forEach((inputElement) => {
            inputElement.addEventListener('change', changeInputsize)
         })

      })

      function changeInputsize(e) {
         let currentStr = ''
         sizeInputs.forEach((input) => {
            const inputs = input.querySelectorAll('input');
            if (inputs[0].value.length) {
               currentStr = currentStr + `${inputs[0].value},`;
            }

         })
         sizeFather.value = currentStr;
      }
   </script>

   <script>
      const seriesInputs = document.querySelectorAll('.series-inputs');
      const seriesFather = document.querySelector('.series-father');

      function startFormatingseries() {
         const arr = seriesFather.value.split(',');
         arr.pop()
         arr.forEach((item, index) => {
            // const colors = item.split('-');
            const inputs = seriesInputs[index * 1].querySelectorAll('input');

            inputs[0].value = item
            // inputs[1].value = seriess[1]
         })
      }
      startFormatingseries()
      seriesInputs.forEach((input) => {
         const inputs = input.querySelectorAll('input');
         inputs.forEach((inputElement) => {
            inputElement.addEventListener('change', changeInputseries)
         })

      })

      function changeInputseries(e) {
         let currentStr = ''
         seriesInputs.forEach((input) => {
            const inputs = input.querySelectorAll('input');
            if (inputs[0].value.length) {
               currentStr = currentStr + `${inputs[0].value},`;
            }

         })
         seriesFather.value = currentStr;
      }
   </script>

   <script>
      const colorInputs = document.querySelectorAll('.color-inputs');
      const colorFather = document.querySelector('.color-father');

      function startFormating() {
         const arr = colorFather.value.split(',');
         arr.pop()
         arr.forEach((item, index) => {
            const colors = item.split('-');
            const inputs = colorInputs[index * 1].querySelectorAll('input');

            inputs[0].value = colors[0]
            inputs[1].value = colors[1]
         })
      }
      startFormating()
      colorInputs.forEach((input) => {
         const inputs = input.querySelectorAll('input');
         inputs.forEach((inputElement) => {
            inputElement.addEventListener('change', changeInputColor)
         })

      })

      function changeInputColor(e) {
         let currentStr = ''
         colorInputs.forEach((input) => {
            const inputs = input.querySelectorAll('input');
            if (inputs[0].value.length && inputs[1].value.length) {
               currentStr = currentStr + `${inputs[0].value}-${inputs[1].value},`;
            }

         })
         colorFather.value = currentStr;
      }
   </script>

   <script>
      const deleteImages = document.querySelectorAll('.delete-img');

      deleteImages.forEach((item) => {
         item.addEventListener('click', e => {
            const parrent = item.parentElement;
            const inputs = parrent.querySelectorAll('input');
            const img = parrent.querySelector('img');
            img.src = '';
            inputs.forEach((input) => {
               if (input.name !== 'staff_id') {
                  input.value = '';
               }
            })
         })
      })
   </script>

   <style>
      .delete-img {
         padding: 3px 6px;
         background: gray;
         cursor: pointer;
         width: fit-content;
         color: white;
         margin-bottom: 5px;
      }

      .icon-form-php {
         border: none;
         width: 30px;
         height: 30px;
         min-width: 30px;
         min-height: 30px;
      }

      .button-form-php {
         border: none;
         width: auto;
         height: auto;
         background-color: inherit;
      }

      .input-form-php {
         max-width: 90px;
      }


      input[type='number']::-webkit-inner-spin-button,
      input[type='number']::-webkit-outer-spin-button {
         -webkit-appearance: none;

         margin: 0;

      }


      input[type='number'] {
         appearance: textfield;

      }

      input[type="text"],
      input[type="number"],
      textarea {
         margin: 0;
      }

      .form-rename-fake {
         cursor: pointer;
      }
   </style>
<?php
}
?>