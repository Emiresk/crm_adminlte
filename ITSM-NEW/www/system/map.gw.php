<?php
/**
 * Created by Emiresk.
 * User: svv
 * Date: 2/25/2016
 * Time: 4:28 PM
 */

require_once 'main.php';

@$type = $_GET['show'];
if(!isset($_GET['show'])){
	go ('?show=logic');
}

$link_array	='
	<script src="style/js/yamap.js" type="text/javascript"></script>
	<script src="style/js/map.js" type="text/javascript"></script>
		<style>
        #yandexmapapi {
            width: 50%;
            height:50%;
        }
    </style>
';

switch ($type) {
	case 'fizik':
		include TPL . 'defa.tpl';
		$type = 'Физическая ';
		include TPL . 'map.tpl';
	break;
	default:
		include TPL . 'defa.tpl';
		$type = 'Логическая ';
		include TPL . 'map.tpl';
	break;
}




		
?>