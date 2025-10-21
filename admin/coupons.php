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


   if (isset($_POST) && isset($_POST['submit_add'])) {
      $date = $_POST['date'] ? $_POST['date'] : date("Y-m=d H:i:s", time());
      $date2 = $_POST['date2'] ? $_POST['date2'] : date("Y-m=d H:i:s", time());


      date_default_timezone_set('Europe/Moscow');
      $creation = date("Y-m-d");



      $act = isset($_POST['coupons_id']) && !empty($_POST['coupons_id']) ? "UPDATE" : "INSERT INTO";
      $where = isset($_POST['coupons_id']) &&  $_POST['coupons_id'] ? $db->parse(" WHERE coupons_id = ?i", $_POST['coupons_id']) : "";

      $coupons_code = !empty($_POST['coupons_code']) ? $_POST['coupons_code'] : '';
      $slug = !empty($coupons_code) ? translitIt($coupons_code) : translitIt(strtolower($_POST['coupons_code']));

      //проверяем, нет ли уже новости с таким slug чтобы не допустить повтора
      if ($db->getRow("SELECT coupons_id FROM coupons WHERE coupons_code = ?s AND coupons_id !=?s", $slug, $_POST['coupons_id'])) {

         $_SESSION['message'] = "Купон с таким кодом уже есть";
         $edit_coupons = array(
            "coupons_data1"        => $date,
            "coupons_date2"        => $date2,
            "coupons_creation"        => $creation,
            "coupons_code"        => $_POST['coupons_code'],
            "coupons_discount"        => $_POST['coupons_discount'],
            "coupons_type"        => $_POST['coupons_type'],
            "coupons_quantity"        => $_POST['coupons_quantity'],
            "coupons_sum"        => $_POST['coupons_mail']
         );
      } else {





         $active = ($act == "INSERT INTO" ? 1 : (int)isset($_POST['active']));

         $query = $db->parse(
            "$act coupons 
            SET 
                coupons_data1 = ?s, 
                coupons_data2 = ?s, 
                coupons_creation = ?s, 
                coupons_code = ?s, 
                coupons_discount = ?s, 
                coupons_type = ?s, 
                coupons_quantity = ?s, 
                coupons_sum = ?s
            $where",
            $date,
            $date2,
            $creation,
            $_POST['coupons_code'],
            $_POST['coupons_discount'],
            $_POST['coupons_type'],
            $_POST['coupons_quantity'],
            $_POST['coupons_sum']
         );




         $coupons_id = (isset($_POST['coupons_id']) && $_POST['coupons_id']) ? $_POST['coupons_id'] : $db->insertId();



         header("location: /admin/coupons.php");

         if ($db->query($query)) {
            $_SESSION['message'] = "Новость успешно " . ($_POST['coupons_id'] ? "отредактирована" : "добавлена");
         } else {
            $_SESSION['message'] = "Ошибка: " . $db->error; // вывод ошибки запроса
         }
      }
   }
   //////Удаление новости
   if (isset($_POST['submit_delete']) && is_numeric($_POST['coupons_id'])) {
      $db->query("DELETE FROM coupons WHERE coupons_id = ?i", $_POST['coupons_id']);
      header("location: /admin/coupons.php");
   }
   //редактирование новости
   if (isset($_POST['go_edit']) && is_numeric($_POST['coupons_id'])) {
      $edit_coupons = $db->getRow("SELECT * FROM coupons WHERE coupons_id = ?i", $_POST['coupons_id']);
   }

   include_once 'template/top.php';
   include_once 'template/header.php';

   $coupons = $db->getAll("SELECT * FROM coupons ORDER BY coupons_data1 DESC");
?>

   <body>




      <form style="width: 95%; margin-bottom: 15px; margin-left: 20px; margin-top: 15px" action="/admin/coupons.php" method="post" enctype="multipart/form-data" class="main">
         <?php
         if (isset($_SESSION['message']) && $_SESSION['message']) {
            echo "<p style='color:red;'>" . $_SESSION['message'] . "</p>";
            unset($_SESSION['message']);
         }
         ?>
         <h1>Купоны</h1>
         <fieldset id="user-details" style="display: none;">

            <table>

               <tr>
                  <td><label for="name">Код:</label></td>
                  <td><input class="form-name" type="text" name="coupons_code" value="<?php echo (isset($edit_coupons) ? $edit_coupons['coupons_code'] : ""); ?>" style="width:600px;" /></td>
               </tr>
               <tr>
                  <td><label for="name">Скидка:</label></td>
                  <td><input type="text" name="coupons_discount" value="<?php echo (isset($edit_coupons) ? $edit_coupons['coupons_discount'] : ""); ?>" style="width:600px;" /></td>
               </tr>
               <tr>
                  <td><label for="name">Тип Скидки:</label></td>
                  <td><select name="coupons_type" required style="width:600px;">
                        <option value="percent" <?php echo (isset($edit_coupons) && $edit_coupons['coupons_type'] == 'percent') ? 'selected' : ''; ?>>%</option>
                        <option value="rub" <?php echo (isset($edit_coupons) && $edit_coupons['coupons_type'] == 'rub') ? ' selected' : ''; ?>>руб</option>
                        <option value="delivery" <?php echo (isset($edit_coupons) && $edit_coupons['coupons_type'] == 'delivery') ? ' selected' : ''; ?>>бесплатная доставка</option>
                     </select></td>
               </tr>
               <tr>
                  <td><label for="name">Тип:</label></td>
                  <td>
                     <select name="coupons_quantity" required style="width:600px;">
                        <option value="одноразовый" <?php echo (isset($edit_coupons) && $edit_coupons['coupons_quantity'] == 'одноразовый') ? 'selected' : ''; ?>>одноразовый</option>
                        <option value="многоразовый" <?php echo (isset($edit_coupons) && $edit_coupons['coupons_quantity'] == 'многоразовый') ? ' selected' : ''; ?>>многоразовый</option>
                     </select>
                  </td>
               </tr>
               <tr>
                  <td><label for="name">Мин. сумма:</label></td>
                  <td><input type="text" name="coupons_sum" value="<?php echo (isset($edit_coupons) ? $edit_coupons['coupons_sum'] : ""); ?>" style="width:600px;" /></td>
               </tr>
               <tr>
                  <td><label for="email">Период действия начало:</label></td>
                  <td><input id="datetimepicker" type="text" name="date" value="<?php echo (isset($edit_coupons) ? $edit_coupons['coupons_data1'] : ""); ?>" /> </td>
               </tr>
               <tr>
                  <td><label for="email">Период действия конец:</label></td>
                  <td><input id="datetimepicker2" class="" type="text" name="date2" value="<?php echo (isset($edit_coupons) ? $edit_coupons['coupons_data2'] : ""); ?>" /> </td>
               </tr>

               <input type='hidden' name='coupons_id' value='<?php echo (isset($edit_coupons) ? $edit_coupons['coupons_id'] : ""); ?>'>


            </table>




            <button type="submit" name="submit_add" style="float:right;" />Отправить</button>

         </fieldset><!--end user-details-->
         <button class="form__more">добавить купон</button>

      </form>

      <?php

      if ($coupons) {

         usort($coupons, function ($a, $b) {
            return $b['coupons_id'] <=> $a['coupons_id'];
         });


         printf("<table class='simple-little-table'><thead><tr>
            <th>ID</th>
            <th>Дата создания</th>
            <th>Код</th>
            <th>Действует с</th>
            <th>Действует до</th>
            <th>Тип скидки</th> 
            <th>Скидка</th>
            <th>Мин. сумма</th>
            <th>Тип купона</th>
            <th>Используется</th>
            <th>Редактировать</th>
            <th>Удалить</th>
          
        </tr>
        </thead>");

         foreach ($coupons as $coupons_element) {
            printf(
               "<tr>
                <td>%d</td>
                <td>%s</td>
                <td>%s</td>
                <td>%s</td>
                <td>%s</td>
                <td>%s</td>
                <td>%s</td>
                <td>%s</td>
                <td>%s</td>
                <td>%s</td>
                <td>
                    <form action='/admin/coupons.php' method='post' style='display:inline;'>
                        <input type='hidden' name='coupons_id' value='%d'>
                        <button class='form-rename button-form-php' type='submit' name='go_edit'>
                            <img class='icon-form-php' src='/admin/image/change.svg' alt='Редактировать'/>
                        </button>
                    </form>
                </td>
                <td>
                    <form action='/admin/coupons.php' method='post' onsubmit=\"return confirm('Вы уверены, что хотите удалить этот купон?');\">
                        <input type='hidden' name='coupons_id' value='%d'>
                        <button class='button-form-php' type='submit' name='submit_delete'>
                            <img class='icon-form-php' src='/admin/image/delete.svg' alt='Удалить'/>
                        </button>
                    </form>
                </td>
            </tr>",
               $coupons_element['coupons_id'],
               $coupons_element['coupons_creation'],
               $coupons_element['coupons_code'],
               $coupons_element['coupons_data1'],
               $coupons_element['coupons_data2'],
               $coupons_element['coupons_type'],
               $coupons_element['coupons_discount'],
               $coupons_element['coupons_sum'],
               $coupons_element['coupons_quantity'],
               $coupons_element['coupons_use'],
               $coupons_element['coupons_id'],
               $coupons_element['coupons_id']
            );
         }

         printf("</table>");
      }
      ?>


   </body>

   <script>
      const formMoreBtn = document.querySelector('.form__more');
      const formName = document.querySelector('.form-name');
      const tableDetails = document.querySelector('#user-details');

      if (formName.value.length) {
         formMoreBtn.style.display = 'none';
         tableDetails.style.display = 'block'
      } else {

         formName.value = generateCoupon()

      }

      formMoreBtn.addEventListener('click', e => {
         e.preventDefault()
         e.stopPropagation()
         formMoreBtn.style.display = 'none';
         tableDetails.style.display = 'block'
      })


      function generateCoupon() {
         const characters = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
         let coupon = '';

         for (let i = 0; i < 4; i++) {
            const randomIndex = Math.floor(Math.random() * characters.length);
            coupon += characters[randomIndex];
         }



         return coupon;
      }
   </script>

   <!-- <script>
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
               input.value = '';
            })
         })
      })
   </script> -->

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

      tr {
         margin-bottom: 15px;
      }
   </style>
<?php
}
?>