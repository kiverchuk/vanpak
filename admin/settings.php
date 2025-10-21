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
	//сохраняем настройки
	if(isset($_POST, $_POST['phone_spb'], $_POST['phone_msk'], $_POST['phone_others'])){
		$db->query("UPDATE settings SET value = ?s WHERE name='phone_spb'", trim($_POST['phone_spb']));
		$db->query("UPDATE settings SET value = ?s WHERE name='phone_spb_clear'", trim($_POST['phone_spb_clear']));
		$db->query("UPDATE settings SET value = ?s WHERE name='phone_msk'", trim($_POST['phone_msk']));
		$db->query("UPDATE settings SET value = ?s WHERE name='phone_msk_clear'", trim($_POST['phone_msk_clear']));
		$db->query("UPDATE settings SET value = ?s WHERE name='phone_others'", trim($_POST['phone_others']));
		$db->query("UPDATE settings SET value = ?s WHERE name='phone_others_clear'", trim($_POST['phone_others_clear']));
	}

	include_once 'template/top.php';
	include_once 'template/header.php';

	$data_settings = $db->getAll("SELECT * FROM settings");
	foreach($data_settings as $setting){
		$settings[$setting['name']] = $setting['value'];
	}


	?>
	
	
	<body> 
		<form action="/admin/settings.php" method="post" class="main">
			<fieldset id="user-details">
				<label for="message">Телефон для Санкт-Петербурга:</label> <br />
				<input name="phone_spb_clear" value="<?php echo $settings['phone_spb_clear'];?>" type="text">  <br />
				<textarea name="phone_spb"><?php echo $settings['phone_spb'];?></textarea> 
				<br />
				<label for="message">Телефон для Москвы:</label> <br />
				<input name="phone_msk_clear" value="<?php echo $settings['phone_msk_clear'];?>" type="text"> <br />
				<textarea name="phone_msk"><?php echo $settings['phone_msk'];?></textarea> 
				<br />
				<label for="message">Телефон для остальных:</label> <br />
				<input name="phone_others_clear" value="<?php echo $settings['phone_others_clear'];?>" type="text"> <br />
				<textarea name="phone_others"><?php echo $settings['phone_others'];?></textarea> 
				<br />
				<button type="submit" name="submit_add" style="float:right;"/>Сохранить</button>
			</fieldset>
		</form>
	</body>
	
	<?php
}
?>