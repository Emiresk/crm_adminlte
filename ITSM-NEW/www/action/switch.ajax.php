<?php

/*
 *	Ajax find ticket
 *	Autor: svv
 *	Date: 4.03.16 
 */

require ('../inc/db_conf.php');

function search ($sqlquery) { 
	
	$sqlquery = trim($sqlquery); 
	$sqlquery = mysql_real_escape_string($sqlquery); 
	$sqlquery = htmlspecialchars($sqlquery);
		if (!empty($sqlquery)){ 
			$sqldata = mysql_query("SELECT * FROM `switch` WHERE 
				`hostname` LIKE '%$sqlquery%'
					OR
				`alias` LIKE '%$sqlquery%' 
					OR 
				`ipaddress` LIKE '%$sqlquery%'
				ORDER BY `id` DESC LIMIT 10");
			if (mysql_num_rows ($sqldata) != '0'){
				echo ( "<a href='ticket.php?mode=find&query=".$sqlquery."&page=0'>".mysql_num_rows ($sqldata)."</a>");
				while ($post = mysql_fetch_assoc ($sqldata)){
					$link = "";
					$text .= "<tr><td>".$post['hostname']."</td><td>".$post['ipaddress']."</td><td>".$post['alias']."</td><td><a class='btn btn-success' href='switch.php?mode=full&id=".$post['id']."'>Просмотр</a></tr>";
					
				}
			}	else	{
				print '<center><h4>По заданной маске совпадений не обнаружено <i class="ion-sad-outline"></i></h4></center>';
			}
		
		} else {
			print '<center><h4>Странно... Но, что мне искать если запрос пустой? <i class="ion-android-sad"></i></h4></center>';
	}
	// 
	return $text;
} 

if (isset ($_POST['query']) && !empty($_POST['query'])){ 
	print "<b>Всего найдено совпадений : ";
	$text = search ($_POST['query']);
	print '</b><table class="table table-hover table-striped">';
	print ($text); 
	print '</table>';
	; 
}
?>