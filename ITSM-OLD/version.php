<?php 
/*
/
/Index of system
////////////////////////////////////////////////////*/
$access_rules = '1';

/*
/
/Connecting root function libraries
////////////////////////////////////////////////////*/
require_once("inc/config.php");
require_once("inc/var.php");
require_once("inc/func.php");

/*
/
/Check authorization and access rights to the page
////////////////////////////////////////////////////*/
session_start(); include("rules.php");

/*
/
/Render form, render body, render main all
////////////////////////////////////////////////////*/
include("forms/index.html");  
$version = file_get_contents('changelog.txt');
echo "<pre>".$version."</pre>";
echo LOVUSHKA;
?>


