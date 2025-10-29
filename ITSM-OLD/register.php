<?php 
require_once("inc/config.php");
require_once("inc/var.php");
require_once("inc/func.php");
include("forms/registr.html");

if(isset($_POST["register"])){
	if(!empty($_POST['caption']) && !empty($_POST['email']) && !empty($_POST['username']) && !empty($_POST['password'])) {
	$username	=	mb_strtolower($_POST['username']);
	$password	=	(md5(md5($_POST['password'] . $salt)));
	$caption	=	$_POST['caption'];
	$email		=	mb_strtolower($_POST['email']);

	$query		=	mysql_query("SELECT * FROM `".DB_USER_TABLE."` WHERE `user`='".$username."'");
	$numrows	=	mysql_num_rows($query);
		if($numrows == 0){
		$id = (count_rows(DB_USER_TABLE) + 1);
		$sql="INSERT INTO `".DB_USER_TABLE."` (`id`, `user`, `pass`, `caption`, `email`, `access`, `birthday`, `pnumber`, `pnumber2`, `home_adr`, `pfoto`, `skype`) VALUES ('$id', '$username', '$password', '$caption', '$email', '1', '0000-00-00', '', '', '', '', '')";
		$result=mysql_query($sql);
		if($result){
				$message = "Аккаунт успешно создан! <a href='login.php'>Войти?</a>";
					} else {
							$message = "Невозможно обработать информацию!";
					}} else {
							$message = "Такой пользователь или почта используются! Придумайте другое...";
					}} else {
							$message = "Не все поля заполнены!";
					}}
	if (!empty($message)){
		echo "<b><p class=\"form-signin\">" . "Ошибка: ". $message . "</p></b>";
		} 
?>
