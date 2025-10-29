<?php 
require_once ('../inc/config.php');
$shifr = $_POST['fname'];
$ip = $_POST['id'];
$sql = "SELECT id from modem where shifr like'%".$shifr."%' OR ip like'%".$ip."%'";
$result = mysql_query($sql);
$row=mysql_fetch_array($result);
echo $row['id'];
?>
