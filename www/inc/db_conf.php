<?php
/**
 * Created by PhpStorm.
 * User: svv
 * Date: 2/25/2016
 * Time: 5:02 PM
 *
 * Global DB param
 */
date_default_timezone_set("Europe/Kiev");
define ("SQL_HOST", "db");
define ("SQL_USER", "root");
define ("SQL_PASS", "root");
define ("SQL_DB",   "database");

$con = 	mysql_connect(SQL_HOST,SQL_USER, SQL_PASS) or die(mysql_error());
mysql_select_db(SQL_DB) or die("Не выбрана База данных. Проверьте конфигурацию файла ");
mysql_query("SET NAMES 'utf8'");




?>