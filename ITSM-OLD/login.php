<?php
session_start();
require_once("inc/config.php");
require_once("inc/var.php");
include("forms/login.html");

if(isset($_SESSION["session_username"])){
header("Location: index.php");
}

if(isset($_POST["login"])){
	if(!empty($_POST['username']) && !empty($_POST['password'])) {
		$username	=	mb_strtolower($_POST['username']);
		$password	=	(md5(md5($_POST['password'] . $salt)));
		$query		=	mysql_query("SELECT * FROM `".DB_USER_TABLE."` WHERE `user` = '".$username."' AND `pass` = '".$password."'");
		$numrows=mysql_num_rows($query);
    if($numrows!=0){
		while($row=mysql_fetch_assoc($query))
			{
				$db_user['id']	=	$row['id'];
				$db_user['user']	=	$row['user'];
				$db_user['pass']	=	$row['pass'];
				$db_user['caption']	=	$row['caption'];
				$db_user['email']	=	$row['email'];
				$db_user['access']	=	$row['access'];
				$db_user['birthday']	=	$row['birthday'];
				$db_user['pnumber']	=	$row['pnumber'];
				$db_user['pnumber2']	=	$row['pnumber2'];
				$db_user['home_adr']	=	$row['home_adr'];
				$db_user['pfoto']	=	$row['pfoto'];
				$db_user['skype']	=	$row['skype'];
				$db_user['lang']	=	$row['lang'];
			}
		if(($username == $db_user['user']) && ($password == $db_user['pass'])){
				$_SESSION = $db_user;
				header("Location: index.php");
    }} else {
				$message =  "Не правильные логин или пароль!";
    }} else {
				$message = 	"Неизвесная ошибка, обратитесь к администратору.";
}}

if (!empty($message)){
	echo "<b><p class=\"form-signin\">" . "Ошибка: ". $message . "</p></b>";
} 
?>
	