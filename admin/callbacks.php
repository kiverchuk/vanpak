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
	$callbacks = $db->getAll("SELECT * FROM `callback` ORDER by `date` DESC");

?>


	<body>
		<table id="grid-basic">
			<thead>
				<tr>
					<th>ID</th>
					<th>Имя</th>
					<th>Почта</th>
					<th>Телефон</th>
					<th>IP</th>
					<th>Дата</th>
					<th>Вопрос</th>
				</tr>
			</thead>
			<?php
			foreach ($callbacks as $callback) {
				echo "<tr><td>$callback[id]</td><td>$callback[name]</td><td>$callback[email]</td><td>$callback[phone]</td><td>$callback[ip]</td><td>$callback[date]</td><td>$callback[site]</td></tr>";
			}

			?>
		</table>

	</body>

<?php
}
?>