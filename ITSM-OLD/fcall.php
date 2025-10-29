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
require_once("module/module.fcall.php");

/*
/
/Check authorization and access rights to the page
////////////////////////////////////////////////////*/
session_start(); 
include("rules.php");
include("forms/fcall.html");  
include("fcall_post.php");

/*
/
/Render form, render body, render main all
////////////////////////////////////////////////////*/
echo LOVUSHKA;
?>


