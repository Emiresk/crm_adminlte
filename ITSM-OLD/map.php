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
include("forms/index.html");  ?>
<center><h2> Логическая карта Realnet</h2></center>
<script type="text/javascript" charset="utf-8" src="https://api-maps.yandex.ru/services/constructor/1.0/js/?sid=xUdWLO6gFLHh2PoO7T_ZIQS8Rnt8bTjv&width=100%&height=100%&lang=ru_UA&sourceType=constructor"></script>

<?
echo LOVUSHKA;
?>


