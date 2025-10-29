<?php
/**
 * Created by Emiresk.
 * User: svv
 * Date: 2/25/2016
 * Time: 4:28 PM
 */

require_once 'main.php';

if(!isset($_GET['mode'])){
	go ('?mode=find');
}

if (isset($_GET['mode']) && $_GET['mode'] == 'find'){
		include TPL . 'defa.tpl';
		include TPL . 'switch.tpl';
}

if (isset($_GET['mode']) && $_GET['mode'] == 'full'){
		include TPL . 'defa.tpl';
		include TPL . 'switch_show_id.tpl';
}

if (isset($_GET['mode']) && $_GET['mode'] == 'full'){
		if (isset($_GET['port']) && $_GET['port'] != NULL){
			include TPL . 'switch_show_port.tpl';
	}
}

if (isset($_GET['change']) && ($_GET['port'] != FALSE)){
	switch ($_GET['change']){
		case vlan:
			
		break;
		case cablediag:
		
		break;
		case state:
		
		break;
		case descr:
		
		break;
		}	
}

?>