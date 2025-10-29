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

if($_SESSION != NULL) {
	go ('index.php');
	} 
	
include TPL . 'login.tpl';
?>