<?php
set_time_limit(0);
define ( 'DB_LOCATION', 'localhost');			// Имя сервера
define ( 'DB_USER', 'host1861087_dev');			// Имя пользователя
define ( 'DB_PASSWORD', 'Y8Z1EiqG');			// Пароль
define ( 'DB_NAME', 'host1861087_dev');			// Имя базы данных



require_once 'safemysql.class.php';
$db = new SafeMysql(array('user' => DB_USER, 'pass' => DB_PASSWORD,'db' => DB_NAME, 'charset' => 'UTF8'));

error_reporting(E_ALL);
ini_set("display_errors", 1);

