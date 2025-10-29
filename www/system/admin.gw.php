<?php
/**
 * Created by Emiresk.
 * User: svv
 * Date: 2/25/2016
 * Time: 4:28 PM
 */

require_once 'main.php';

if(isset($_GET['reg_user'])){
	include TPL . 'defa.tpl';
	include TPL . 'reg_user.tpl';
}

if(isset($_POST['create_new_user'])){
	create_user($_POST);
}

else {
	include TPL . 'defa.tpl';
	include TPL . 'admin.tpl';	
	}
?>