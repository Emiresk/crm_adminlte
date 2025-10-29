<?php 
require_once("inc/config.php");
require_once("inc/var.php");
require_once("inc/func.php");

if(isset($_POST['param'])){
	@header("Location: /modem.php?mode=find&param=".mysql_escape_string($_POST['param']));
	exit;
}
/*
if(isset($_GET['port'])){
	header("Location: modem.php?mode=full&id=". $_GET['id'] ."&port=". $_GET['port'];
	exit;
}
*/
if (isset($_GET['mode'])){
	$type = $_GET['mode'];
		switch ($type){ 
			case 'full':
				if(isset($_GET['id'])){
					show_full_modem($_GET['id']);
				}
				if(isset($_GET['port'])){
					show_ports_detail($_GET['port']);
				}
				if((isset($_GET['fdb'])) && ($_GET['fdb'] == 'ok')){
					get_fdb($_GET['id']);
				}
				
				if((isset($_GET['counter'])) && ($_GET['counter'] == 'ok')){
					get_counter($_GET['id']);
				}
			break;
			case 'add':
			
			break;
			case 'ref':
				
			break;
			case 'gen':
				
			break;
			case 'find':
				include("forms/find_mdm.html"); 
								if(isset($_GET['param'])){
										show_modem($_GET['param']);
										

				}
			break;}
}
?>


