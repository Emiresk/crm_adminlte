<?php
/**
 * Created by Emiresk.
 * User: svv
 * Date: 2/25/2016
 * Time: 4:28 PM
 */

require_once 'main.php';

@$error = $_GET['error'];

switch ($error) {
	case 404:
		include TPL . '404.tpl';
	break;
	case 500:
		include TPL . '500.tpl';
	break;
	case 200:
		include TPL . '200.tpl';
	break;
	default:
		include TPL . '200.tpl';
	break;
}




		
?>