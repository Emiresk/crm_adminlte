<?php
/**
 * Created by Emiresk.
 * User: svv
 * Date: 2/25/2016
 * Time: 4:28 PM
 */

require_once 'main.php';

Rules::Guard();

if (isset($_FILES["file"])) {
	$uploaddir = $_SERVER['DOCUMENT_ROOT'] . '/attach/';
	$uploadfile = $uploaddir . basename($_FILES['file']['name']);
		if (move_uploaded_file($_FILES['file']['tmp_name'], $uploadfile)) 
		{
			ticket_add_attach($_FILES['file']);
			ticket_add_changes ('5');
		}
	go ($_SERVER['REQUEST_URI']);
	}
	
if (isset($_POST['tick_mess'])){
	ticket_add_comm();
	go ($_SERVER['REQUEST_URI']);	
}

if (isset($_POST['close'])){
	ticket_close();
	go ($_SERVER['REQUEST_URI']);
}

if (isset($_POST['save'])){
	ticket_save($_POST);
	go ($_SERVER['REQUEST_URI']);
}

if (isset($_POST['ticket_open'])){
	ticket_open($_POST['id']);
	go ($_SERVER['REQUEST_URI']);
}

if (isset($_POST['create_ticket_address'])){
	ticket_add_address($_POST);
}

if (isset($_POST['create_ticket_other'])){
	ticket_add_other($_POST);
}

if (isset($_GET['error'])){
		include TPL . 'defa.tpl';
		include TPL . $_GET["error"] . '.tpl';
}

if (!isset($_GET['mode']) || $_GET == NULL){
	if (!isset($_GET['error'])){
		include TPL . 'defa.tpl';
		include TPL . 'ticket.tpl';
		ticket_show('unclose');
	}
}

if (isset($_GET['mode']) && $_GET['mode'] == 'list'){
		if(!isset($_GET['page']) || ($_GET['page'] < 0)) $_GET['page'] = 0;
		include TPL . 'defa.tpl';
		include TPL . 'ticket.tpl';
		ticket_show($_GET['view'],$_GET['page']);
}

if (isset($_GET['mode']) && $_GET['mode'] == 'full'){
		ticket_valid($_GET['id']);
}

if (isset($_GET['mode']) && $_GET['mode'] == 'new'){
		if (isset($_GET['type']) && $_GET['type'] == 'ticket'){
			include TPL . 'defa.tpl';
			include TPL . 'ticket_new_other.tpl';
			}
		elseif (isset($_GET['type']) && $_GET['type'] == 'address'){
			include TPL . 'defa.tpl';
			include TPL . 'ticket_new_adr.tpl';
		}
		else {
			include TPL . 'defa.tpl';
			include TPL . 'ticket_new.tpl';
		}
}

if (isset($_GET['mode']) && $_GET['mode'] == 'find'){
		if (isset ($_GET['query'])) {
			include TPL . 'defa.tpl';
			include TPL . 'ticket_find_query.tpl';
			ticket_find_query($_GET['query'],$_GET['page']);
			exit;
		}
		include TPL . 'defa.tpl';
		include TPL . 'ticket_find.tpl';
}	


?>