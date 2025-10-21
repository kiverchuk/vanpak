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
	///////////////////////////////////////////////
	/////////////добавление новости////////////////
	///////////////////////////////////////////////
	if(isset($_POST) && isset($_POST['submit_add'])){
		$date = $_POST['date'] ? $_POST['date'] : date("Y-m=d H:i:s", time());


		$act = $_POST['staffe_id'] ? "UPDATE" : "INSERT INTO";
		$where = $_POST['staffe_id'] ? $db->parse(" WHERE staffe_id = ?i", $_POST['staffe_id']) : "";

		$slug = $_POST['staffe_slug'] ? translitIt($_POST['staffe_slug']) : translitIt(strtolower($_POST['name']));
		
		//проверяем, нет ли уже новости с таким slug чтобы не допустить повтора
		if($db->getRow("SELECT staffe_id FROM staffe WHERE staffe_slug = ?s AND staffe_id !=?s", $slug, $_POST['staffe_id'])){
			$_SESSION['message'] = "Новость с таким URI уже есть.";
			$edit_staffe = array("staffe_title"=>$_POST['name'], "staffe_phone"=>$_POST['staffe_phone'], "staffe_dob"=>$_POST['staffe_dob'], "staffe_sort"=>$_POST['staffe_sort'], "staffe_mail"=>$_POST['staffe_mail'], "staffe_cat"=>$_POST['staffe_cat'], "staffe_slider"=>$_POST['staffe_slider'], "staffe_post"=>$_POST['staffe_post'], "staffe_incline"=>$_POST['staffe_incline'], "staffe_slug"=>$_POST['staffe_slug'], "staffe_date"=>$date, "staffe_preview"=>$_FILES['preview']['name'] ? $_FILES['preview']['name'] : $_POST['staffe_preview'], "staffe_old_price"=>$_POST['old_price'], "staffe_discount_price"=>$_POST['discount_price']);
		}else{
			$active = ($act=="INSERT INTO" ? 1 : (int)isset($_POST['active']));
			$query = $db->parse("$act staffe SET staffe_title = ?s, staffe_post = ?s, staffe_incline = ?s, staffe_phone = ?s, staffe_dob = ?s, staffe_sort = ?s, staffe_mail = ?s, staffe_cat = ?s, staffe_slider = ?s, staffe_meta_keywords = ?s, staffe_meta_description = ?s, staffe_meta_title = ?s, staffe_date = ?s, staffe_preview = ?s, staffe_slug = ?s $where", $_POST['name'], $_POST['staffe_post'], $_POST['staffe_incline'], $_POST['staffe_phone'], $_POST['staffe_dob'], $_POST['staffe_sort'], $_POST['staffe_mail'], $_POST['staffe_cat'], $_POST['staffe_slider'], $_POST['staffe_meta_keywords'], $_POST['staffe_meta_description'], $_POST['staffe_meta_title'], $date, $_FILES['preview']['name'] ? $_FILES['preview']['name'] : $_POST['staffe_preview'], $slug);

			if($db->query($query)) $_SESSION['message'] = "Новость успешно ".($_POST['staffe_id'] ? "отредактирована" : "добавлена");

			$staffe_id = (isset($_POST['staffe_id']) && $_POST['staffe_id']) ? $_POST['staffe_id'] : $db->insertId();
			$uploadfile = $_SERVER['DOCUMENT_ROOT']."/img/staffe/$staffe_id-".basename($_FILES['preview']['name']);
			
			if($_FILES['preview']){
				// Копируем файл из каталога для временного хранения файлов:
				move_uploaded_file($_FILES['preview']['tmp_name'], $uploadfile);
			}

			header("location: /admin/staffe.php");
		}

	}
	//////Удаление новости
	if(isset($_POST['submit_delete']) && is_numeric($_POST['staffe_id'])){
		$db->query("DELETE FROM staffe WHERE staffe_id = ?i", $_POST['staffe_id']);
		header("location: /admin/staffe.php");
	}
	//редактирование новости
	if(isset($_POST['go_edit']) && is_numeric($_POST['staffe_id'])){
		$edit_staffe = $db->getRow("SELECT * FROM staffe WHERE staffe_id = ?i", $_POST['staffe_id']);
		
	}

	include_once 'template/top.php';
	include_once 'template/header.php';

	$staffe = $db->getAll("SELECT * FROM staffe ORDER BY staffe_date DESC");
	?>
	<body> 
		
		<form action="/admin/staffe.php" method="post" enctype="multipart/form-data" class="main"> 
			<?php
				if(isset($_SESSION['message']) && $_SESSION['message']){
					echo "<p style='color:red;'>".$_SESSION['message']."</p>";
					unset($_SESSION['message']);
				}
			?>
			<fieldset id="user-details">	
				
				<table><tr><td><label for="name">Имя сотрудника:</label></td>
				<td><input type="text" name="name" value="<?php echo (isset($edit_staffe) ? $edit_staffe['staffe_title'] : "");?>" required  style="width:600px;"/> </td></tr>

				<table><tr><td><label for="name">Имя сотрудника склоненное:</label></td>
				<td><input type="text" name="staffe_incline" value="<?php echo (isset($edit_staffe) ? $edit_staffe['staffe_incline'] : "");?>" required  style="width:600px;"/> </td></tr>

				<table><tr><td><label for="name">Должность сотрудника:</label></td>
				<td><input type="text" name="staffe_post" value="<?php echo (isset($edit_staffe) ? $edit_staffe['staffe_post'] : "");?>" required  style="width:600px;"/> </td></tr>

				<table><tr><td><label for="name">Телефон сотрудника:</label></td>
				<td><input type="text" name="staffe_phone" value="<?php echo (isset($edit_staffe) ? $edit_staffe['staffe_phone'] : "");?>" required  style="width:600px;"/> </td></tr>

				<table><tr><td><label for="name">Добавочный номер:</label></td>
				<td><input type="text" name="staffe_dob" value="<?php echo (isset($edit_staffe) ? $edit_staffe['staffe_dob'] : "");?>" required  style="width:600px;"/> </td></tr>

				<table><tr><td><label for="name">Индекс сотрудника для сортировки:</label></td>
				<td><input type="text" name="staffe_sort" value="<?php echo (isset($edit_staffe) ? $edit_staffe['staffe_sort'] : "");?>" required  style="width:600px;"/> </td></tr>

				<table><tr><td><label for="name">Почта сотрудника:</label></td>
				<td><input type="text" name="staffe_mail" value="<?php echo (isset($edit_staffe) ? $edit_staffe['staffe_mail'] : "");?>" required  style="width:600px;"/> </td></tr>

								<table>
				<tr>
					<td><label for="name">Почта сотрудника:</label></td>
					<td>
						<select name="staffe_cat" required style="width:600px;">
						<option value="1"<?php echo (isset($edit_staffe) && $edit_staffe['staffe_cat'] == '1') ? ' selected' : ''; ?>>Руководители</option>
						<option value="2"<?php echo (isset($edit_staffe) && $edit_staffe['staffe_cat'] == '2') ? ' selected' : ''; ?>>Коммерческий департамент</option>
						<option value="3"<?php echo (isset($edit_staffe) && $edit_staffe['staffe_cat'] == '3') ? ' selected' : ''; ?>>Департамент логистики и транспорта</option>
						<option value="4"<?php echo (isset($edit_staffe) && $edit_staffe['staffe_cat'] == '4') ? ' selected' : ''; ?>>Таможенный департамент</option>
						</select>
					</td>
				</tr>

				<tr>
					<td><label for="name">Показывать в слайдере:</label></td>
					<td>
						<select name="staffe_slider" required style="width:600px;">
						<option value="1"<?php echo (isset($edit_staffe) && $edit_staffe['staffe_slider'] == '1') ? ' selected' : ''; ?>>Да</option>
						<option value="2"<?php echo (isset($edit_staffe) && $edit_staffe['staffe_slider'] == '2') ? ' selected' : ''; ?>>Нет</option>
						</select>
					</td>
				</tr>

				<tr><td><label for="name">URI новости:</label></td>
				<td><input type="text" name="staffe_slug" value="<?php echo  (isset($edit_staffe) ? $edit_staffe['staffe_slug'] : "") ;?>" style="width:600px;"/></td></tr>
			
				<tr><td><label for="email">Дата публикации:</label></td>
				<td><input id="datetimepicker" type="text" name="date" value="<?php echo  (isset($edit_staffe) ? $edit_staffe['staffe_date'] : "");?>"/> </td></tr>
				
				<tr><td><label for="name">Meta Keywords:</label></td>
				<td><input type="text" name="staffe_meta_keywords" value="<?php echo  (isset($edit_staffe) ? $edit_staffe['staffe_meta_keywords'] : "") ;?>" style="width:600px;"/></td></tr>

				<tr><td><label for="name">Meta Title:</label></td>
				<td><input type="text" name="staffe_meta_title" value="<?php echo  (isset($edit_staffe) ? $edit_staffe['staffe_meta_title'] : "") ;?>" style="width:600px;"/></td></tr>

				</table>

				<label for="message">Meta Description:</label>
				<p><textarea name="staffe_meta_description" style="width:800px;"><?php echo  (isset($edit_staffe) ? $edit_staffe['staffe_meta_description'] : "");?></textarea></p>

				<label for="message">Превью новости:</label> 
				<div class="hold"><img id="blah" src="<?php echo (isset($edit_staffe['staffe_id']) ? "/img/staffe/$edit_staffe[staffe_id]-$edit_staffe[staffe_preview]" : "");?>" alt=" " width="168"></div><input id="imgInp" name="preview" type="file">

				<input type='hidden' name='staffe_id' value='<?php echo (isset($edit_staffe) ? $edit_staffe['staffe_id'] : "");?>'>
				<input type='hidden' name='staffe_preview' value='<?php echo (isset($edit_staffe) ? $edit_staffe['staffe_preview'] : "");?>'>
			
				<button type="submit" name="submit_add" style="float:right;"/>Отправить</button>
			
			</fieldset><!--end user-details-->
			 
		</form>	
		<?php
			if($staffe){
				
				printf("<table class='simple-little-table'><thead><tr>
						<th>ID</th>
						<th>Название</th>
						<th>URI</th>
						<th>Дата публикации</th>
						<th></th>
						<th></th>
					</tr>
					</thead>");
				foreach($staffe as $staffe_element){
					printf("<tr>
					<td>%d</td>
					<td>%s</td>
					<td>%s</td>
					<td>%s</td>
					<td><form action='/admin/staffe.php' method='post'><button type='submit' name='go_edit'>Редактировать</button><input type='hidden' name='staffe_id' value='%d'></form></td>
					<td><form action='/admin/staffe.php' method='post'><button type='submit' name='submit_delete'>Удалить</button><input type='hidden' name='staffe_id' value='%d'></form></td></tr>", $staffe_element['staffe_id'], $staffe_element['staffe_title'], $staffe_element['staffe_slug'], $staffe_element['staffe_date'], $staffe_element['staffe_id'], $staffe_element['staffe_id']);
				}

				printf("</table>");
			}
		?>	
	</body> 
<?php
}
?>