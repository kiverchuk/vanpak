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
		// $date = $_POST['date'] ? $_POST['date'] : date("Y-m=d H:i:s", time());

		$_POST['vace_text'] = str_replace('\"', '"', $_POST['vace_text']);

		$act = $_POST['vace_id'] ? "UPDATE" : "INSERT INTO";
		$where = $_POST['vace_id'] ? $db->parse(" WHERE vace_id = ?i", $_POST['vace_id']) : "";

		$slug = $_POST['vace_slug'];
		
		//проверяем, нет ли уже новости с таким slug чтобы не допустить повтора
		if($db->getRow("SELECT vace_id FROM vace WHERE vace_text = ?s AND vace_id !=?s", $slug, $_POST['vace_id'])){
			$_SESSION['message'] = "Новость с таким URI уже есть.";
			$edit_vace = array("vace_title"=>$_POST['name'], "vace_slug"=>$_POST['vace_slug'], "vace_cat"=>$_POST['vace_cat'],  "vace_text"=>$_POST['vace_text'],  "vace_preview"=>$_POST['vace_preview'], "vace_old_price"=>$_POST['old_price'], "vace_discount_price"=>$_POST['discount_price']);
		}else{
			$active = ($act=="INSERT INTO" ? 1 : (int)isset($_POST['active']));
			$query = $db->parse("$act vace SET vace_title = ?s, vace_text = ?s,  vace_meta_title = ?s, vace_cat = ?s,  vace_preview = ?s, vace_slug = ?s $where", $_POST['name'], $_POST['vace_text'],   $_POST['vace_meta_title'], $_POST['vace_cat'],  $_POST['vace_preview'], $slug);

			if($db->query($query)) $_SESSION['message'] = "Новость успешно ".($_POST['vace_id'] ? "отредактирована" : "добавлена");

			$vace_id = (isset($_POST['vace_id']) && $_POST['vace_id']) ? $_POST['vace_id'] : $db->insertId();
			$uploadfile = $_SERVER['DOCUMENT_ROOT']."/img/vace/$vace_id-".basename($_FILES['preview']['name']);
			
			if($_FILES['preview']){
				// Копируем файл из каталога для временного хранения файлов:
				move_uploaded_file($_FILES['preview']['tmp_name'], $uploadfile);
			}

			header("location: /admin/vacancyen.php");
		}

	}
	//////Удаление новости
	if(isset($_POST['submit_delete']) && is_numeric($_POST['vace_id'])){
		$db->query("DELETE FROM vace WHERE vace_id = ?i", $_POST['vace_id']);
		header("location: /admin/vacancyen.php");
	}
	//редактирование новости
	if(isset($_POST['go_edit']) && is_numeric($_POST['vace_id'])){
		$edit_vace = $db->getRow("SELECT * FROM vace WHERE vace_id = ?i", $_POST['vace_id']);
		
	}

	include_once 'template/top.php';
	include_once 'template/header.php';

	$vace = $db->getAll("SELECT * FROM vace ORDER BY vace_id DESC");
	?>
	<body> 
		
		<form action="/admin/vacancyen.php" method="post" enctype="multipart/form-data" class="main"> 
			<?php
				if(isset($_SESSION['message']) && $_SESSION['message']){
					echo "<p style='color:red;'>".$_SESSION['message']."</p>";
					unset($_SESSION['message']);
				}
			?>
			<fieldset id="user-details">	
				
				<table><tr><td><label for="name">Название вакансии:</label></td>
				<td><input type="text" name="name" value="<?php echo (isset($edit_vace) ? $edit_vace['vace_title'] : "");?>" required  style="width:600px;"/> </td></tr>

				<tr><td><label for="name">Зарплата вакансии:</label></td>
				<td><input type="text" name="vace_slug" value="<?php echo  (isset($edit_vace) ? $edit_vace['vace_slug'] : "") ;?>" style="width:600px;"/></td></tr>
			
				
				
				

				<tr><td><label for="name">Опыт:</label></td>
				<td><input type="text" name="vace_meta_title" value="<?php echo  (isset($edit_vace) ? $edit_vace['vace_meta_title'] : "") ;?>" style="width:600px;"/></td></tr>
				
				<tr><td><label for="name">Занятость:</label></td>
				<td><input type="text" name="vace_preview" value="<?php echo  (isset($edit_vace) ? $edit_vace['vace_preview'] : "") ;?>" style="width:600px;"/></td></tr>

				</table>

				<tr>
					<td><label for="name">Вакансия активна:</label></td>
					<td>
						<select name="vace_cat" required style="width:600px;">
						<option value="1"<?php echo (isset($edit_vace) && $edit_vace['vace_cat'] == '1') ? ' selected' : ''; ?>>Активна</option>
						<option value="0"<?php echo (isset($edit_vace) && $edit_vace['vace_cat'] == '0') ? ' selected' : ''; ?>>Нет</option>
						</select>
					</td>
				</tr>

				

				<label for="message">Текст вакансии:</label> 
				<textarea name="vace_text"  class="tiny"><?php echo  (isset($edit_vace) ? $edit_vace['vace_text'] : "");?></textarea> 


				<input type='hidden' name='vace_id' value='<?php echo (isset($edit_vace) ? $edit_vace['vace_id'] : "");?>'>
			
				<button type="submit" name="submit_add" style="float:right;"/>Отправить</button>
			
			</fieldset><!--end user-details-->
			 
		</form>	
		<?php
			if($vace){
				
				printf("<table class='simple-little-table'><thead><tr>
						<th>ID</th>
						<th>Название</th>
						<th>URI</th>
						<th>Дата публикации</th>
						<th></th>
						<th></th>
					</tr>
					</thead>");
				foreach($vace as $vace_element){
					printf("<tr>
					<td>%d</td>
					<td>%s</td>
					<td>%s</td>
					<td>%s</td>
					<td><form action='/admin/vacancyen.php' method='post'><button type='submit' name='go_edit'>Редактировать</button><input type='hidden' name='vace_id' value='%d'></form></td>
					<td><form action='/admin/vacancyen.php' method='post'><button type='submit' name='submit_delete'>Удалить</button><input type='hidden' name='vace_id' value='%d'></form></td></tr>", $vace_element['vace_id'], $vace_element['vace_title'], $vace_element['vace_slug'], $vace_element['vace_date'], $vace_element['vace_id'], $vace_element['vace_id']);
				}

				printf("</table>");
			}
		?>	
	</body> 
<?php
}
?>