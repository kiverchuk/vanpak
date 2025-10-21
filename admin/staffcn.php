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


		$act = $_POST['staff_id'] ? "UPDATE" : "INSERT INTO";
		$where = $_POST['staff_id'] ? $db->parse(" WHERE staff_id = ?i", $_POST['staff_id']) : "";

		$slug = $_POST['staff_slug'] ? translitIt($_POST['staff_slug']) : translitIt(strtolower($_POST['name']));
		
		//проверяем, нет ли уже новости с таким slug чтобы не допустить повтора
		if($db->getRow("SELECT staff_id FROM staffc WHERE staff_slug = ?s AND staff_id !=?s", $slug, $_POST['staff_id'])){
			$_SESSION['message'] = "Новость с таким URI уже есть.";
			$edit_staff = array("staff_title"=>$_POST['name'], "staff_phone"=>$_POST['staff_phone'], "staff_dob"=>$_POST['staff_dob'], "staff_sort"=>$_POST['staff_sort'], "staff_mail"=>$_POST['staff_mail'], "staff_cat"=>$_POST['staff_cat'], "staff_slider"=>$_POST['staff_slider'], "staff_post"=>$_POST['staff_post'], "staff_incline"=>$_POST['staff_incline'], "staff_slug"=>$_POST['staff_slug'], "staff_date"=>$date, "staff_preview"=>$_FILES['preview']['name'] ? $_FILES['preview']['name'] : $_POST['staff_preview'], "staff_old_price"=>$_POST['old_price'], "staff_discount_price"=>$_POST['discount_price']);
		}else{
			$active = ($act=="INSERT INTO" ? 1 : (int)isset($_POST['active']));
			$query = $db->parse("$act staffc SET staff_title = ?s, staff_post = ?s, staff_incline = ?s, staff_phone = ?s, staff_dob = ?s, staff_sort = ?s, staff_mail = ?s, staff_cat = ?s, staff_slider = ?s, staff_meta_keywords = ?s, staff_meta_description = ?s, staff_meta_title = ?s, staff_date = ?s, staff_preview = ?s, staff_slug = ?s $where", $_POST['name'], $_POST['staff_post'], $_POST['staff_incline'], $_POST['staff_phone'], $_POST['staff_dob'], $_POST['staff_sort'], $_POST['staff_mail'], $_POST['staff_cat'], $_POST['staff_slider'], $_POST['staff_meta_keywords'], $_POST['staff_meta_description'], $_POST['staff_meta_title'], $date, $_FILES['preview']['name'] ? $_FILES['preview']['name'] : $_POST['staff_preview'], $slug);

			if($db->query($query)) $_SESSION['message'] = "Новость успешно ".($_POST['staff_id'] ? "отредактирована" : "добавлена");

			$staff_id = (isset($_POST['staff_id']) && $_POST['staff_id']) ? $_POST['staff_id'] : $db->insertId();
			$uploadfile = $_SERVER['DOCUMENT_ROOT']."/img/staffc/$staff_id-".basename($_FILES['preview']['name']);
			
			if($_FILES['preview']){
				// Копируем файл из каталога для временного хранения файлов:
				move_uploaded_file($_FILES['preview']['tmp_name'], $uploadfile);
			}

			header("location: /admin/staffcn.php");
		}

	}
	//////Удаление новости
	if(isset($_POST['submit_delete']) && is_numeric($_POST['staff_id'])){
		$db->query("DELETE FROM staffc WHERE staff_id = ?i", $_POST['staff_id']);
		header("location: /admin/staffcn.php");
	}
	//редактирование новости
	if(isset($_POST['go_edit']) && is_numeric($_POST['staff_id'])){
		$edit_staff = $db->getRow("SELECT * FROM staffc WHERE staff_id = ?i", $_POST['staff_id']);
		
	}

	include_once 'template/top.php';
	include_once 'template/header.php';

	$staff = $db->getAll("SELECT * FROM staffc ORDER BY staff_date DESC");
	?>
	<body> 
		
		<form action="/admin/staffcn.php" method="post" enctype="multipart/form-data" class="main"> 
			<?php
				if(isset($_SESSION['message']) && $_SESSION['message']){
					echo "<p style='color:red;'>".$_SESSION['message']."</p>";
					unset($_SESSION['message']);
				}
			?>
			<fieldset id="user-details">	
				
				<table><tr><td><label for="name">Имя сотрудника:</label></td>
				<td><input type="text" name="name" value="<?php echo (isset($edit_staff) ? $edit_staff['staff_title'] : "");?>" required  style="width:600px;"/> </td></tr>

				<table><tr><td><label for="name">Имя сотрудника склоненное:</label></td>
				<td><input type="text" name="staff_incline" value="<?php echo (isset($edit_staff) ? $edit_staff['staff_incline'] : "");?>" required  style="width:600px;"/> </td></tr>

				<table><tr><td><label for="name">Должность сотрудника:</label></td>
				<td><input type="text" name="staff_post" value="<?php echo (isset($edit_staff) ? $edit_staff['staff_post'] : "");?>" required  style="width:600px;"/> </td></tr>

				<table><tr><td><label for="name">Телефон сотрудника:</label></td>
				<td><input type="text" name="staff_phone" value="<?php echo (isset($edit_staff) ? $edit_staff['staff_phone'] : "");?>" required  style="width:600px;"/> </td></tr>

				<table><tr><td><label for="name">Добавочный номер:</label></td>
				<td><input type="text" name="staff_dob" value="<?php echo (isset($edit_staff) ? $edit_staff['staff_dob'] : "");?>" required  style="width:600px;"/> </td></tr>

				<table><tr><td><label for="name">Индекс сотрудника для сортировки:</label></td>
				<td><input type="text" name="staff_sort" value="<?php echo (isset($edit_staff) ? $edit_staff['staff_sort'] : "");?>" required  style="width:600px;"/> </td></tr>

				<table><tr><td><label for="name">Почта сотрудника:</label></td>
				<td><input type="text" name="staff_mail" value="<?php echo (isset($edit_staff) ? $edit_staff['staff_mail'] : "");?>" required  style="width:600px;"/> </td></tr>

								<table>
				<tr>
					<td><label for="name">Почта сотрудника:</label></td>
					<td>
						<select name="staff_cat" required style="width:600px;">
						<option value="1"<?php echo (isset($edit_staff) && $edit_staff['staff_cat'] == '1') ? ' selected' : ''; ?>>Руководители</option>
						<option value="2"<?php echo (isset($edit_staff) && $edit_staff['staff_cat'] == '2') ? ' selected' : ''; ?>>Коммерческий департамент</option>
						<option value="3"<?php echo (isset($edit_staff) && $edit_staff['staff_cat'] == '3') ? ' selected' : ''; ?>>Департамент логистики и транспорта</option>
						<option value="4"<?php echo (isset($edit_staff) && $edit_staff['staff_cat'] == '4') ? ' selected' : ''; ?>>Таможенный департамент</option>
						</select>
					</td>
				</tr>

				<tr>
					<td><label for="name">Показывать в слайдере:</label></td>
					<td>
						<select name="staff_slider" required style="width:600px;">
						<option value="1"<?php echo (isset($edit_staff) && $edit_staff['staff_slider'] == '1') ? ' selected' : ''; ?>>Да</option>
						<option value="2"<?php echo (isset($edit_staff) && $edit_staff['staff_slider'] == '2') ? ' selected' : ''; ?>>Нет</option>
						</select>
					</td>
				</tr>

				<tr><td><label for="name">URI новости:</label></td>
				<td><input type="text" name="staff_slug" value="<?php echo  (isset($edit_staff) ? $edit_staff['staff_slug'] : "") ;?>" style="width:600px;"/></td></tr>
			
				<tr><td><label for="email">Дата публикации:</label></td>
				<td><input id="datetimepicker" type="text" name="date" value="<?php echo  (isset($edit_staff) ? $edit_staff['staff_date'] : "");?>"/> </td></tr>
				
				<tr><td><label for="name">Meta Keywords:</label></td>
				<td><input type="text" name="staff_meta_keywords" value="<?php echo  (isset($edit_staff) ? $edit_staff['staff_meta_keywords'] : "") ;?>" style="width:600px;"/></td></tr>

				<tr><td><label for="name">Meta Title:</label></td>
				<td><input type="text" name="staff_meta_title" value="<?php echo  (isset($edit_staff) ? $edit_staff['staff_meta_title'] : "") ;?>" style="width:600px;"/></td></tr>

				</table>

				<label for="message">Meta Description:</label>
				<p><textarea name="staff_meta_description" style="width:800px;"><?php echo  (isset($edit_staff) ? $edit_staff['staff_meta_description'] : "");?></textarea></p>

				<label for="message">Превью новости:</label> 
				<div class="hold"><img id="blah" src="<?php echo (isset($edit_staff['staff_id']) ? "/img/staffc/$edit_staff[staff_id]-$edit_staff[staff_preview]" : "");?>" alt=" " width="168"></div><input id="imgInp" name="preview" type="file">

				<input type='hidden' name='staff_id' value='<?php echo (isset($edit_staff) ? $edit_staff['staff_id'] : "");?>'>
				<input type='hidden' name='staff_preview' value='<?php echo (isset($edit_staff) ? $edit_staff['staff_preview'] : "");?>'>
			
				<button type="submit" name="submit_add" style="float:right;"/>Отправить</button>
			
			</fieldset><!--end user-details-->
			 
		</form>	
		<?php
			if($staff){
				
				printf("<table class='simple-little-table'><thead><tr>
						<th>ID</th>
						<th>Название</th>
						<th>URI</th>
						<th>Дата публикации</th>
						<th></th>
						<th></th>
					</tr>
					</thead>");
				foreach($staff as $staff_element){
					printf("<tr>
					<td>%d</td>
					<td>%s</td>
					<td>%s</td>
					<td>%s</td>
					<td><form action='/admin/staffcn.php' method='post'><button type='submit' name='go_edit'>Редактировать</button><input type='hidden' name='staff_id' value='%d'></form></td>
					<td><form action='/admin/staffcn.php' method='post'><button type='submit' name='submit_delete'>Удалить</button><input type='hidden' name='staff_id' value='%d'></form></td></tr>", $staff_element['staff_id'], $staff_element['staff_title'], $staff_element['staff_slug'], $staff_element['staff_date'], $staff_element['staff_id'], $staff_element['staff_id']);
				}

				printf("</table>");
			}
		?>	
	</body> 
<?php
}
?>