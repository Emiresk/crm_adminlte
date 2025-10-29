<?php 
date_default_timezone_set("Europe/Kiev"); // или Europe/Madrid
define("DB_SERVER", "db");
define("DB_USER", "root");
define("DB_PASS", "root");
define("DB_NAME", "database");

$salt = 'xuytebeaneparol';

$con = 	mysql_connect(DB_SERVER,DB_USER, DB_PASS) or die(mysql_error());
mysql_select_db(DB_NAME) or die("Не выбрана База данных. Проверьте конфигурацию файла config.php!");
mysql_query("SET NAMES 'utf8'");
?>
