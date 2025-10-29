<?php
/**
 * Created by Emiresk.
 * User: svv
 * Date: 2/25/2016
 * Time: 4:28 PM
 */

session_start();
require_once 'main.php';
require_once 'init.d.php';


if(!$_SESSION){
	go ('login.php'); 
} 

include TPL . 'defa.tpl';
require_once 'system/error.gw.php';

?>