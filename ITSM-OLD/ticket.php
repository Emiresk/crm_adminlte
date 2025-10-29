<?php 
/*
/
/Index of system
////////////////////////////////////////////////////*/
$access_rules = '1';

/*
/
/Check authorization and access rights to the page
////////////////////////////////////////////////////*/
session_start(); include("rules.php");
include("forms/index.html"); 
include("ticket_post.php");

/*
/
/Render form, render body, render main all
////////////////////////////////////////////////////*/
echo LOVUSHKA;
?>


