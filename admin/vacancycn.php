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

		$_POST['vac_text'] = str_replace('\"', '"', $_POST['vac_text']);

		$act = $_POST['vac_id'] ? "UPDATE" : "INSERT INTO";
		$where = $_POST['vac_id'] ? $db->parse(" WHERE vac_id = ?i", $_POST['vac_id']) : "";

		$slug = $_POST['vac_slug'];
		
		//проверяем, нет ли уже новости с таким slug чтобы не допустить повтора
		if($db->getRow("SELECT vac_id FROM vacc WHERE vac_text = ?s AND vac_id !=?s", $slug, $_POST['vac_id'])){
			$_SESSION['message'] = "Новость с таким URI уже есть.";
			$edit_vac = array("vac_title"=>$_POST['name'], "vac_slug"=>$_POST['vac_slug'], "vac_cat"=>$_POST['vac_cat'],  "vac_text"=>$_POST['vac_text'],  "vac_preview"=>$_POST['vac_preview'], "vac_old_price"=>$_POST['old_price'], "vac_discount_price"=>$_POST['discount_price']);
		}else{
			$active = ($act=="INSERT INTO" ? 1 : (int)isset($_POST['active']));
			$query = $db->parse("$act vacc SET vac_title = ?s, vac_text = ?s,  vac_meta_title = ?s, vac_cat = ?s,  vac_preview = ?s, vac_slug = ?s $where", $_POST['name'], $_POST['vac_text'],   $_POST['vac_meta_title'], $_POST['vac_cat'],  $_POST['vac_preview'], $slug);

			if($db->query($query)) $_SESSION['message'] = "Новость успешно ".($_POST['vac_id'] ? "отредактирована" : "добавлена");

			$vac_id = (isset($_POST['vac_id']) && $_POST['vac_id']) ? $_POST['vac_id'] : $db->insertId();
			$uploadfile = $_SERVER['DOCUMENT_ROOT']."/img/vac/$vac_id-".basename($_FILES['preview']['name']);
			
			if($_FILES['preview']){
				// Копируем файл из каталога для временного хранения файлов:
				move_uploaded_file($_FILES['preview']['tmp_name'], $uploadfile);
			}

			header("location: /admin/vacancycn.php");
		}

	}
	//////Удаление новости
	if(isset($_POST['submit_delete']) && is_numeric($_POST['vac_id'])){
		$db->query("DELETE FROM vacc WHERE vac_id = ?i", $_POST['vac_id']);
		header("location: /admin/vacancycn.php");
	}
	//редактирование новости
	if(isset($_POST['go_edit']) && is_numeric($_POST['vac_id'])){
		$edit_vac = $db->getRow("SELECT * FROM vacc WHERE vac_id = ?i", $_POST['vac_id']);
		
	}

	include_once 'template/top.php';
	include_once 'template/header.php';

	$vac = $db->getAll("SELECT * FROM vacc ORDER BY vac_id DESC");
	?>
	<body> 
		
		<form action="/admin/vacancycn.php" method="post" enctype="multipart/form-data" class="main"> 
			<?php
				if(isset($_SESSION['message']) && $_SESSION['message']){
					echo "<p style='color:red;'>".$_SESSION['message']."</p>";
					unset($_SESSION['message']);
				}
			?>
			<fieldset id="user-details">	
				
				<table><tr><td><label for="name">Название вакансии:</label></td>
				<td><input type="text" name="name" value="<?php echo (isset($edit_vac) ? $edit_vac['vac_title'] : "");?>" required  style="width:600px;"/> </td></tr>

				<tr><td><label for="name">Зарплата вакансии:</label></td>
				<td><input type="text" name="vac_slug" value="<?php echo  (isset($edit_vac) ? $edit_vac['vac_slug'] : "") ;?>" style="width:600px;"/></td></tr>
			
				
				
				

				<tr><td><label for="name">Опыт:</label></td>
				<td><input type="text" name="vac_meta_title" value="<?php echo  (isset($edit_vac) ? $edit_vac['vac_meta_title'] : "") ;?>" style="width:600px;"/></td></tr>
				
				<tr><td><label for="name">Занятость:</label></td>
				<td><input type="text" name="vac_preview" value="<?php echo  (isset($edit_vac) ? $edit_vac['vac_preview'] : "") ;?>" style="width:600px;"/></td></tr>

				</table>

				<tr>
					<td><label for="name">Вакансия активна:</label></td>
					<td>
						<select name="vac_cat" required style="width:600px;">
						<option value="1"<?php echo (isset($edit_vac) && $edit_vac['vac_cat'] == '1') ? ' selected' : ''; ?>>Активна</option>
						<option value="0"<?php echo (isset($edit_vac) && $edit_vac['vac_cat'] == '0') ? ' selected' : ''; ?>>Нет</option>
						</select>
					</td>
				</tr>

				

				<label for="message">Текст вакансии:</label> 
				<textarea name="vac_text"  class="tiny"><?php echo  (isset($edit_vac) ? $edit_vac['vac_text'] : "");?></textarea> 


				<input type='hidden' name='vac_id' value='<?php echo (isset($edit_vac) ? $edit_vac['vac_id'] : "");?>'>
			
				<button type="submit" name="submit_add" style="float:right;"/>Отправить</button>
			
			</fieldset><!--end user-details-->
			 
		</form>	
		<?php
			if($vac){
				
				printf("<table class='simple-little-table'><thead><tr>
						<th>ID</th>
						<th>Название</th>
						<th>URI</th>
						<th>Дата публикации</th>
						<th></th>
						<th></th>
					</tr>
					</thead>");
				foreach($vac as $vac_element){
					printf("<tr>
					<td>%d</td>
					<td>%s</td>
					<td>%s</td>
					<td>%s</td>
					<td><form action='/admin/vacancycn.php' method='post'><button type='submit' name='go_edit'>Редактировать</button><input type='hidden' name='vac_id' value='%d'></form></td>
					<td><form action='/admin/vacancycn.php' method='post'><button type='submit' name='submit_delete'>Удалить</button><input type='hidden' name='vac_id' value='%d'></form></td></tr>", $vac_element['vac_id'], $vac_element['vac_title'], $vac_element['vac_slug'], $vac_element['vac_date'], $vac_element['vac_id'], $vac_element['vac_id']);
				}

				printf("</table>");
			}
		?>	
	</body> 
<?php
}
?>