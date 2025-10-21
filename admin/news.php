<?php
if (! ini_get('date.timezone')) {
	date_default_timezone_set('GMT');
}
ini_set('post_max_size', '150M');
ini_set('max_execution_time', '300');
ini_set('memory_limit', '256M');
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

	if (isset($_POST['news_text']) && strlen($_POST['news_text']) > 10000) {
		// var_dump(strlen($_POST['news_text']));
		
	    // Если текст очень большой, сохраняем его в файл
	    $chunksDir = $_SERVER['DOCUMENT_ROOT'] . '/admin/chunks/';
		if (!is_dir($chunksDir)) {
		    mkdir($chunksDir, 0755, true);
		}
	    $tempFile = $chunksDir . 'large_text_' . md5(session_id() . time()) . '.tmp';
	    file_put_contents($tempFile, $_POST['news_text']);
	    $_POST['news_text'] = "FILE:" . basename($tempFile);
	}

	if (isset($_POST) && isset($_POST['submit_add'])) {
			$_POST['news_text'] = str_replace('\"', '"', $_POST['news_text']);

		    $newsText = $_POST['news_text'];
    		// var_dump($newsText );
		    // Если текст сохранен в файле, читаем его
		    if (strpos($newsText, 'FILE:') === 0) {
		        $fileName = str_replace('FILE:', '', $newsText);
		        $filePath = $chunksDir . $fileName;
		        if (file_exists($filePath)) {
		            $newsText = file_get_contents($filePath);
		            	// var_dump($newsText );
    		// exit();
		            unlink($filePath); // Удаляем временный файл
		        }
		    }
    		// exit();

		$date = $_POST['date'] ? $_POST['date'] : date("Y-m=d H:i:s", time());

		// $_POST['news_text'] = str_replace('\"', '"', $_POST['news_text']);


		$act = $_POST['news_id'] ? "UPDATE" : "INSERT INTO";
		$where = $_POST['news_id'] ? $db->parse(" WHERE news_id = ?i", $_POST['news_id']) : "";

		$slug = $_POST['news_slug'] ? translitIt($_POST['news_slug']) : translitIt(strtolower($_POST['name']));

		//проверяем, нет ли уже новости с таким slug чтобы не допустить повтора
		if ($db->getRow("SELECT news_id FROM news WHERE news_slug = ?s AND news_id !=?s", $slug, $_POST['news_id'])) {
			$_SESSION['message'] = "Новость с таким URI уже есть.";
			$edit_news = array("news_title" => $_POST['name'], "news_slug" => $_POST['news_slug'],  "news_text" => $newsText, "news_date" => $date, "news_preview" => $_FILES['preview']['name'] ? $_FILES['preview']['name'] : $_POST['news_preview'], "news_old_price" => $_POST['old_price'], "news_discount_price" => $_POST['discount_price']);
		} else {
			$active = ($act == "INSERT INTO" ? 1 : (int)isset($_POST['active']));
			$query = $db->parse("$act news SET news_title = ?s, news_text = ?s, news_meta_keywords = ?s, news_meta_description = ?s, news_meta_title = ?s, news_date = ?s, news_preview = ?s, news_slug = ?s $where", $_POST['name'], $newsText, $_POST['news_meta_keywords'], $_POST['news_meta_description'], $_POST['news_meta_title'], $date, $_FILES['preview']['name'] ? $_FILES['preview']['name'] : $_POST['news_preview'], $slug);
			$db->query("SET NAMES utf8mb4");
			if ($db->query($query)) $_SESSION['message'] = "Новость успешно " . ($_POST['news_id'] ? "отредактирована" : "добавлена");

			$news_id = (isset($_POST['news_id']) && $_POST['news_id']) ? $_POST['news_id'] : $db->insertId();
			$uploadfile = $_SERVER['DOCUMENT_ROOT'] . "/img/news/$news_id-" . basename($_FILES['preview']['name']);

			if ($_FILES['preview']) {
				// Копируем файл из каталога для временного хранения файлов:
				move_uploaded_file($_FILES['preview']['tmp_name'], $uploadfile);
			}

			header("location: /admin/news.php");
		}
	}
	//////Удаление новости
	if (isset($_POST['submit_delete']) && is_numeric($_POST['news_id'])) {
		$db->query("DELETE FROM news WHERE news_id = ?i", $_POST['news_id']);
		header("location: /admin/news.php");
	}
	//редактирование новости
	if (isset($_POST['go_edit']) && is_numeric($_POST['news_id'])) {
		$edit_news = $db->getRow("SELECT * FROM news WHERE news_id = ?i", $_POST['news_id']);
	}

	include_once 'template/top.php';
	include_once 'template/header.php';

	$news = $db->getAll("SELECT * FROM news ORDER BY news_date DESC");
?>

	<body>

		<form action="/admin/news.php" method="post" enctype="multipart/form-data" class="main">
			<?php
			if (isset($_SESSION['message']) && $_SESSION['message']) {
				echo "<p style='color:red;'>" . $_SESSION['message'] . "</p>";
				unset($_SESSION['message']);
			}
			?>
			<fieldset id="user-details">

				<table>
					<tr>
						<td><label for="name">Название новости:</label></td>
						<td><input type="text" name="name" value="<?php echo (isset($edit_news) ? $edit_news['news_title'] : ""); ?>" required style="width:600px;" /> </td>
					</tr>

					<tr>
						<td><label for="name">URI новости:</label></td>
						<td><input type="text" name="news_slug" value="<?php echo (isset($edit_news) ? $edit_news['news_slug'] : ""); ?>" style="width:600px;" /></td>
					</tr>

					<tr>
						<td><label for="email">Дата публикации:</label></td>
						<td><input id="datetimepicker" type="text" name="date" value="<?php echo (isset($edit_news) ? $edit_news['news_date'] : ""); ?>" /> </td>
					</tr>

					<tr>
						<td><label for="name">Meta Keywords:</label></td>
						<td><input type="text" name="news_meta_keywords" value="<?php echo (isset($edit_news) ? $edit_news['news_meta_keywords'] : ""); ?>" style="width:600px;" /></td>
					</tr>

					<tr>
						<td><label for="name">Meta Title:</label></td>
						<td><input type="text" name="news_meta_title" value="<?php echo (isset($edit_news) ? $edit_news['news_meta_title'] : ""); ?>" style="width:600px;" /></td>
					</tr>

				</table>

				<label for="message">Meta Description:</label>
				<p><textarea name="news_meta_description" style="width:800px;"><?php echo (isset($edit_news) ? $edit_news['news_meta_description'] : ""); ?></textarea></p>

				<label for="message">Текст новости:</label>
				<textarea name="news_text" class="tiny"><?php echo (isset($edit_news) ? $edit_news['news_text'] : ""); ?></textarea>

				<label for="message">Превью новости:</label>
				<div class="hold"><img id="blah" src="<?php echo (isset($edit_news['news_id']) ? "/img/news/$edit_news[news_id]-$edit_news[news_preview]" : ""); ?>" alt=" " width="168"></div><input id="imgInp" name="preview" type="file">

				<input type='hidden' name='news_id' value='<?php echo (isset($edit_news) ? $edit_news['news_id'] : ""); ?>'>
				<input type='hidden' name='news_preview' value='<?php echo (isset($edit_news) ? $edit_news['news_preview'] : ""); ?>'>

				<button type="submit" name="submit_add" style="float:right;" />Отправить</button>

			</fieldset><!--end user-details-->

		</form>
		<?php
		if ($news) {

			printf("<table class='simple-little-table'><thead><tr>
						<th>ID</th>
						<th>Название</th>
						<th>URI</th>
						<th>Дата публикации</th>
						<th></th>
						<th></th>
					</tr>
					</thead>");
			foreach ($news as $news_element) {
				printf("<tr>
					<td>%d</td>
					<td>%s</td>
					<td>%s</td>
					<td>%s</td>
					<td><form action='/admin/news.php'  method='post'><button type='submit' name='go_edit'>Редактировать</button><input type='hidden' name='news_id' value='%d'></form></td>
					<td><form action='/admin/news.php' onsubmit=\"return confirm('Вы уверены, что хотите удалить этот элемент?');\" method='post'><button type='submit' name='submit_delete'>Удалить</button><input type='hidden' name='news_id' value='%d'></form></td></tr>", $news_element['news_id'], $news_element['news_title'], $news_element['news_slug'], $news_element['news_date'], $news_element['news_id'], $news_element['news_id']);
			}

			printf("</table>");
		}
		?>
	</body>
<?php
}
?>