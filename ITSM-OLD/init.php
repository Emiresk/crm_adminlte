<?php
/*////////////////////////////////////////////////////
/Gateway $GET requsts
////////////////////////////////////////////////////*/
session_start();
$user = $_SESSION["id"];
require_once("inc/func.php");


if (isset($_GET['alarm'])) {
	$alarm = $_GET['alarm'];
					switch ($alarm) 
								{
									case 'add':
										$text = $_POST["text"];
										add_alarm($text,$user);
										header("Location: index.php");
										exit;
									break;
									
									case 'del':
										del_alarm($_GET["id"]);
										header("Location: index.php");
										exit;
									break;
								}
}



?>


