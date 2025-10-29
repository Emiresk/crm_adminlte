<?php
/**
 * Created by Emiresk.
 * User: svv
 * Date: 2/25/2016
 * Time: 4:28 PM
 */

require_once 'main.php';
require_once 'init.d.php';
require_once MDL. 'profile.mod.php';

Rules::Guard();

if ($_SERVER['REQUEST_URI'] == '/profile.php'){
	go('profile.php?id=' . $_SESSION['id']);
}

if (isset($_GET['id'])){
	if ($_GET['id'] == $_SESSION['id']){
		$user_profile = $Profile->get_user();
		$notify = $Profile->notify();
		include TPL . 'defa.tpl';
		include TPL . 'profile_edit.tpl';

	}
	else {
		$user_data = $Profile->get_user();
		if($user_data != 0){
			include TPL . 'defa.tpl';
			include TPL . 'profile_read.tpl';
		}
		else {
			@go ('error.php?error=404');
		}
	}
}

if ((isset($_GET['mode'])) && ($_GET['mode'] == 'private')){
		echo 1;
	}

if (isset($_POST['save_form'])) {
	$diff = array_diff_assoc( $_POST , $user_profile); 
}
		
?>