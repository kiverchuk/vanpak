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



      date_default_timezone_set('Europe/Moscow');
      $creation = date("Y-m-d");



      $act = isset($_POST['hashtag_id']) && !empty($_POST['hashtag_id']) ? "UPDATE" : "INSERT INTO";
      $where = isset($_POST['hashtag_id']) &&  $_POST['hashtag_id'] ? $db->parse(" WHERE hashtag_id = ?i", $_POST['hashtag_id']) : "";

      $hashtag_code = !empty($_POST['hashtag_code']) ? $_POST['hashtag_code'] : '';
      $slug = !empty($hashtag_code) ? translitIt($hashtag_code) : translitIt(strtolower($_POST['hashtag_code']));

      //проверяем, нет ли уже новости с таким slug чтобы не допустить повтора
      if ($db->getRow("SELECT hashtag_id FROM hashtag2 WHERE hashtag_code = ?s AND hashtag_id !=?s", $slug, $_POST['hashtag_id'])) {

         $_SESSION['message'] = "Купон с таким кодом уже есть";
         $edit_hashtag2 = array(
            "hashtag_code"        => $_POST['hashtag_code'],

         );
      } else {





         $active = ($act == "INSERT INTO" ? 1 : (int)isset($_POST['active']));

         $hashtag_id = (isset($_POST['hashtag_id']) && $_POST['hashtag_id']) ? $_POST['hashtag_id'] : $db->insertId();


         if ($act === "INSERT INTO") {
            $query = $db->parse("INSERT INTO hashtag2 (hashtag_code) VALUES (?s)", $hashtag_code);
         } else {
            $query = $db->parse("UPDATE hashtag2 SET hashtag_code = ?s $where", $hashtag_code);
         }

         // Выполнение запроса
         if ($db->query($query)) {
            $_SESSION['message'] = "Хештег успешно " . ($hashtag_id ? "отредактирован" : "добавлен");
            header("Location: /admin/hashtag2.php"); // Редирект
            exit(); // Завершение скрипта после редиректа
         } else {
            $_SESSION['message'] = "Ошибка: " . $db->error(); // Вывод ошибок
         }






         header("location: /admin/hashtag2.php");

         if ($db->query($query)) {
            $_SESSION['message'] = "Хештег успешно " . ($_POST['hashtag_id'] ? "отредактирован" : "добавлен");
         } else {
            $_SESSION['message'] = "Ошибка: " . $db->error; // вывод ошибки запроса
         }
      }
   }
   //////Удаление новости
   if (isset($_POST['submit_delete']) && is_numeric($_POST['hashtag_id'])) {
      $db->query("DELETE FROM hashtag2 WHERE hashtag_id = ?i", $_POST['hashtag_id']);
      header("location: /admin/hashtag2.php");
   }
   //редактирование новости
   if (isset($_POST['go_edit']) && is_numeric($_POST['hashtag_id'])) {
      $edit_hashtag2 = $db->getRow("SELECT * FROM hashtag2 WHERE hashtag_id = ?i", $_POST['hashtag_id']);
   }

   include_once 'template/top.php';
   include_once 'template/header.php';

   $hashtag2 = $db->getAll("SELECT * FROM hashtag2 ORDER BY hashtag_id DESC");
?>

   <body>




      <form style="width: 95%; margin-bottom: 15px; margin-left: 20px; margin-top: 15px" action="/admin/hashtag2.php" method="post" enctype="multipart/form-data" class="main">
         <?php
         if (isset($_SESSION['message']) && $_SESSION['message']) {
            echo "<p style='color:red;'>" . $_SESSION['message'] . "</p>";
            unset($_SESSION['message']);
         }
         ?>
         <h1>Хештеги</h1>
         <fieldset id="user-details" style="display: none;">

            <table>

               <tr>
                  <td><label for="name">Код:</label></td>
                  <td><input class="form-name" type="text" name="hashtag_code" value="<?php echo (isset($edit_hashtag2) ? $edit_hashtag2['hashtag_code'] : ""); ?>" style="width:600px;" /></td>
               </tr>



               <input type='hidden' name='hashtag_id' value='<?php echo (isset($edit_hashtag2) ? $edit_hashtag2['hashtag_id'] : ""); ?>'>


            </table>




            <button type="submit" name="submit_add" style="float:right;" />Отправить</button>

         </fieldset><!--end user-details-->
         <button class="form__more">добавить хештег</button>

      </form>

      <?php
      if ($hashtag2) {
         printf("<table class='simple-little-table'><thead><tr>
                <th>ID</th>
                <th>Название</th>
                <th></th>
                <th></th>
            </tr>
            </thead>");
         foreach ($hashtag2 as $hashtag_element) {
            printf(
               "<tr>
                <td>%d</td>
                <td>%s</td>
                <td><form action='/admin/hashtag2.php' method='post'><button type='submit' name='go_edit'>Редактировать</button><input type='hidden' name='hashtag_id' value='%d'></form></td>
                <td><form action='/admin/hashtag2.php' onsubmit=\"return confirm('Вы уверены, что хотите удалить этот элемент?');\" method='post'><button type='submit' name='submit_delete'>Удалить</button><input type='hidden' name='hashtag_id' value='%d'></form></td></tr>",
               $hashtag_element['hashtag_id'],
               $hashtag_element['hashtag_code'],
               $hashtag_element['hashtag_id'],
               $hashtag_element['hashtag_id']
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



      }

      formMoreBtn.addEventListener('click', e => {
         e.preventDefault()
         e.stopPropagation()
         formMoreBtn.style.display = 'none';
         tableDetails.style.display = 'block'
      })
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