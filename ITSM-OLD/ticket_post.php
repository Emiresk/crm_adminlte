<?php 
require_once("inc/config.php");
require_once("inc/var.php");
require_once("inc/func.php");


/*
/
/Requst ticket button
////////////////////////////////////////////////////////////////////*/

if (isset($_POST['btn'])){
		switch ($_POST['btn'])	
		{
			case 'add_com':
							if(!empty($_POST['id']) && !empty($_POST['comm'])){
								add_comment($_POST['id'],$_POST['user'],$_POST['comm']);
								header("Location: ticket.php?mode=full&id=".$_POST['id']);
								exit;	
							}						
			break;
			case 'save_ch':{
							save_changes($_POST);
							if($_POST['status'] == '5'){
								close_ticket($_POST['id'],$_POST['user']);
							}
							exit;
							}
			break;
			
			case 'clos_ti':{
							close_ticket($_POST['id'],$_POST['user']);
							exit;
							}
			break;
		}
}

if (isset($_POST['ticket'])){
			add_ticket($_POST);
			exit;
}



/*
/
/Main constructor
////////////////////////////////////////////////////////////////////*/

if (isset($_GET['mode'])) {
	$ticket = $_GET['mode'];
					switch ($ticket) 
								{
									case 'all':
											if(isset($_GET['list']))	{
												view_all($_GET['list']);
											} else{
												view_all('0');
											}
									break;				
									case 'full':
											if($_GET['id']){
												if(exist_q($_GET['id']) == true){
														if(!close_q($_GET['id'])){
																include "forms/view_tick.html";
															}else {
																include "forms/view_tick_close.html";
															}}else {
															echo "<h2>Неверно указан ID заявки.Или она не создана или уже удалена</h2>";
															}}else {
												echo "<h2>Неверно указан ID заявки.Или она не создана или уже удалена</h2>";
											}
											
									break;				
									case 'new':
											include "forms/new_tick.html";
									break;								
									case 'open':
											if(isset($_GET['list']))	{
												if(($_GET['list']) != NULL){
												view_open($_GET['list']);
												}
											} else{
												if(!isset($_GET['list'])){
												view_open('0');
												}
											}
									break;
									case 'find':
											include "forms/find_tick.html";
									break;
								}	
} 	else  { view_open('0'); }
?>


