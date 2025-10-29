<?php 
require_once("inc/config.php");
require_once("inc/var.php");
require_once("module/module.fcall.php");

/*
/
/Main constructor
////////////////////////////////////////////////////////////////////*/

$month = array(
'01'	=>	' Января',
'02'	=>	' Февраля',
'03'	=>	' Марта',
'04'	=>	' Апреля',
'05'	=>	' Мая',
'06'	=>	' Июня',
'07'	=>	' Июля',
'08'	=>	' Августа',
'09'	=>	' Сентября',
'10'	=>	' Октября',
'11'	=>	' Ноября',
'12'	=>	' Декабря'
);

if (isset($_GET['mode'])) {
		$call = $_GET['mode'];
					switch ($call) 
								{
									case 'fullday':
										$day = $_GET['day'];
										$capt= $_GET['day'].($month[date("m")]);
										$date = $day;
										echo "<center><h3>Просмотр заявок на $capt</h3></center>";
										call_on_day($date);
										echo "<a href='ticket.php?mode=new' class='btn btn-primary'>Новая заявка</a>";
									break;				
									
								}	
} else { open_calendar(); }


include("module/module.fcall.res");

?>


