<?php 
require_once("inc/config.php");
require_once("module/class.icq.php");
require_once("module/class.sms.php");
/*
*
* Global functions
*
*/

function sksort(&$array, $subkey="id", $sort_ascending=true) {
    if (count($array))
        $temp_array[key($array)] = array_shift($array);

    foreach($array as $key => $val){
        $offset = 0;
        $found = false;
        foreach($temp_array as $tmp_key => $tmp_val)
        {
            if(!$found and strtolower($val[$subkey]) > strtolower($tmp_val[$subkey]))
            {
                $temp_array = array_merge(    (array)array_slice($temp_array,0,$offset),
                                            array($key => $val),
                                            array_slice($temp_array,$offset)
                                          );
                $found = true;
            }
            $offset++;
        }
        if(!$found) $temp_array = array_merge($temp_array, array($key => $val));
    }

    if ($sort_ascending) $array = array_reverse($temp_array);

    else $array = $temp_array;
}




function db_fetch_a($str){
	$sqldata = mysql_query($str);
	return mysql_fetch_assoc($sqldata);
}

function translit($s) {
  $s = (string) $s;
  $s = strip_tags($s);
  $s = str_replace(array("\n", "\r"), " ", $s);
  $s = preg_replace("/\s+/", ' ', $s);
  $s = trim($s);
  $s = function_exists('mb_strtolower') ? mb_strtolower($s) : strtolower($s); 
  $s = strtr($s, array('а'=>'a','б'=>'b','в'=>'v','г'=>'g','д'=>'d','е'=>'e','ё'=>'e','ж'=>'j','з'=>'z','и'=>'i','й'=>'y','к'=>'k','л'=>'l','м'=>'m','н'=>'n','о'=>'o','п'=>'p','р'=>'r','с'=>'s','т'=>'t','у'=>'u','ф'=>'f','х'=>'h','ц'=>'c','ч'=>'ch','ш'=>'sh','щ'=>'shch','ы'=>'y','э'=>'e','ю'=>'yu','я'=>'ya','ъ'=>'','ь'=>''));
  return $s;
}

function clear_snmp($s) {
  $s = str_replace(array("STRING: ", "INTEGER: ", "Gauge32: ", "Timeticks: ", "Hex-STRING: ", "Counter32: ", '"'), "", $s);
  $s = trim($s);
  return $s;
}


function req_icq($id){
	$sqldata = mysql_query("SELECT `icq` FROM `".DB_USER_TABLE."` WHERE `id`=".$id);
	$sqldata = mysql_fetch_assoc($sqldata);
	return $sqldata['icq'];
}


function notice($user_id,$send){
	if($user_id != 0){
	define('UIN', 673556146);
    define('PASSWORD', 'Realnet_f7');
    $icq = new WebIcqLite();
	if($icq->connect(UIN, PASSWORD)){
        if(!$icq->send_message($user_id, $send)){
            echo $icq->error;
        }
        $icq->disconnect();
    }else{
        echo $icq->error;
    }}
}


function count_rows($table_name){
	$sqldata	=	"SELECT COUNT(*) AS id FROM ".$table_name;
    $count	=	mysql_query($sqldata);
    $res	=	mysql_fetch_assoc($count);
    return $res['id'];
}

function count_max($table){
	$result = mysql_query ("SELECT MAX(id) AS maxid FROM ".$table);
	$num_rows = mysql_fetch_assoc($result);
	return $num_rows['maxid'];
}

function pcolor($pri = '1'){
	$prio = array(
	'1'	=>	'active',
	'2'	=>	'warning',
	'3'	=>	'danger',
	'4'	=>	'info'
	);
	return $prio[$pri];
}

function dtime($date) {
		$chars = preg_split("/(\s+|!|,)/", $date);
		$data = explode ('-',$chars[0]);
		$time = explode (':',$chars[1]);
		$result = $time[0].":".$time[1]." ".$data[2].".".$data[1].".".$data[0];
		return $result;
}

function nor_date($date) {
		$month = array(
			'01'	=>	'Янв','02'	=>	'Фев',
			'03'	=>	'Марта','04'	=>	'Апр','05'	=>	'Мая',
			'06'	=>	'Июня','07'	=>	'Июля','08'	=>	'Авг',
			'09'	=>	'Сент','10'	=>	'Окт','11'	=>	'Ноя',
			'12'	=>	'Дек'
			);
		$chars = preg_split("/(\s+|!|,)/", $date);
		$data = explode ('-',$chars[0]);
		$time = explode (':',$chars[1]);
		$result = $data[2].".".$month[$data[1]].".".$data[0]." / ".$time[0].":".$time[1];
		return $result;
}

function show_capt($table, $id){
	$sqldata = mysql_query("SELECT `caption` FROM `".$table."` WHERE `id` = ".$id);
	$row = mysql_fetch_assoc($sqldata);
	return $row['caption'];
}

function like_capt($par){
	
	$sqldata = mysql_query("SELECT * FROM `build` WHERE `caption` LIKE '".ret_par($par)."'");
	$sqldata = mysql_fetch_assoc($sqldata);
	return $sqldata['id'];
}

function user_cap($id){
	$sqldata = mysql_query ("SELECT `caption` FROM `users` WHERE `id` =".$id);
	$row = mysql_fetch_assoc($sqldata);
	return $row['caption'];
}

/*
*
*Index file functions
*
*/

function show_alarm(){
	echo "<div class=row><h1>Сейчас активно</h1><hr>";
	echo "<table class='table table-hover'>
	<thead><th>Автор</th>
		<th>Сообщение</th>
		<th>Дата/Время</th>
		<th>#</th>
	</thead><tbody>";
	$sqldata = mysql_query ("SELECT * FROM alarm");
			while ($row = mysql_fetch_assoc($sqldata)) {
			echo "<tr>
			<td>".show_capt('users',$row['user_id'])."</td>
			<td>".$row['text']."</td>
			<td>".$row['datetime']."</td>
			<td><a href=init.php?alarm=del&id=".$row['id']."><i class='fa fa-times'></i></a></td>
			</tr>";
			}
	echo "</tbody></table>";
	mysql_free_result($sqldata);
	echo "<hr><h3>Добавить сообщение</h3>";
	include ("forms/alarm_add.html");
}

function del_alarm($id){
	$result = mysql_query("DELETE FROM `alarm` WHERE `id` = ".$id);
	return 0;
}

function add_alarm($text,$user_id){
	$id = count_max('alarm');$id++;
	$today = date("Y-m-d H:i:s");
	$query = mysql_query("INSERT INTO `alarm` (`id`, `user_id`, `text`, `datetime`) VALUES ('$id', '$user_id', '". mysql_real_escape_string($text) ."', '$today')");
	return 0;
}

function close_q($id){
	$sqldata = mysql_query("SELECT `status` FROM `".DB_TICKET_TABLE."` WHERE `id` = ".$id);
	$sqldata = mysql_fetch_assoc($sqldata);
	if($sqldata['status'] == '5'){
		$result = TRUE;
	} else {
		$result = FALSE;
	}
	return $result;
}

function exist_q($id){
	$sqldata = mysql_query("SELECT * FROM `".DB_TICKET_TABLE."` WHERE `id` = ".$id);
	$sqldata = mysql_num_rows($sqldata);
	return $sqldata;
}


/*
*
*Ticket functions
*
*/

function add_ticket($mass){
	$id = count_max('ticket');$id++;
	$today = date("Y-m-d H:i:s");
	$query = mysql_query("INSERT INTO `".DB_TICKET_TABLE."` (`id`, `user_id`, `cr_dtime`, `st_dtime`, `ch_dtime`, `title`, `descr`, `status`, `category`, `priority`, `performer`, `grup_per`) VALUES ('".$id."', '".$mass['user_id']."', '".$today."', '".$mass['starttime_t']."', '".$today."', '".mysql_real_escape_string($mass['header_t'])."', '".mysql_real_escape_string($mass['body_t'])."', '".$mass['status_t']."', '".$mass['cat_t']."', '".$mass['priority_t']."', '".$mass['referer_t']."', '".$mass['g_referer_t']."');");
	$send = "Ticket ID:".$id."\nCategory:".translit(show_capt('category',$mass['cat_t']))."\nHeader:".translit($mass['header_t'])."\n".translit($mass['body_t'])."\nStartTime: ".translit(nor_date($mass['starttime_t']));
	$icq = req_icq($mass['referer_t']);
	notice($icq,$send);
	header("Location: ticket.php?mode=full&id=".$id);
	mysql_free_result($query);
	return 0;
}

function close_ticket($id,$sid){
	$sqldata = mysql_query("UPDATE `".DB_TICKET_TABLE."` SET `STATUS` = 5 WHERE `id` =".$id);
	$text = "Пользователь ".user_cap($sid)." <b>закрыл заявку</b>";
	add_comment($id,$sid,$text);
	header("Location: ticket.php?mode=full&id=".$_POST['id']);
}

function paginator($state = 0){
	if($state == 0){$status = " WHERE `status` IN (1,2,3,4,6)" ;$mode = "open";}
	if($state == 1){$status = "";$mode = "all";}
	$index = 1;
	$page = 0;
	$sqldata = mysql_fetch_row(mysql_query("SELECT COUNT(*) FROM `".DB_TICKET_TABLE."`".$status));
	if($sqldata[0] >= 21) {
	$req = intval(ceil($sqldata[0]/20));
		echo "<ul class='pagination'>";
		while ($index <= $req){
				$pages = (20 * $page);
				echo "<li><a href=ticket.php?mode=".$mode."&list=".$pages.">".$index."</a></li>";
				$index++;$page++;
			}
		echo "</ul>";
	} else {}
}

function view_open($list = 0){
	$sqldata = mysql_query("SELECT * FROM `".DB_TICKET_TABLE."` WHERE `status` != 5 ORDER BY `id` DESC LIMIT ".$list.", 20");
	echo "<table class='table table-striped'>
			<thead>
				<tr>
					<th>ID</th>
					<th>Заголовок</th>
					<th>Дата создания</th>
					<th>Время начала</th>
					<th>Автор</th>
					<th>Категория</th>
					<th>Статус</th>
					<th>Приоритет</th>
					<th>Назначен</th>
				</tr>
			</thead>
			<tbody class='small'>";
			while ($row = mysql_fetch_assoc($sqldata)) {
				echo "<tr class='small ".pcolor($row['priority'])."'><td>".$row['id']."</td>";
				echo "<td><a href='?mode=full&id=".$row['id']."'>".$row['title']."</a></td>";
				echo "<td>".nor_date($row['cr_dtime'])."</td>";
				echo "<td>".nor_date($row['st_dtime'])."</td>";
				echo "<td>".show_capt('users',$row['user_id'])."</td>";
				echo "<td>".show_capt('category',$row['category'])."</td>";
				echo "<td>".show_capt('status',$row['status'])."</td>";
				echo "<td>".show_capt('priority',$row['priority'])."</td>";
				echo "<td>".show_capt('users',$row['performer'])."</td></tr>";
			}echo "</tbody></table>";
	paginator();
	
}

function view_all($list){
	$sqldata = mysql_query("SELECT * FROM `".DB_TICKET_TABLE."` ORDER BY `id` DESC LIMIT ".$list.", 20");
	echo "<table class='table table-striped'>
			<thead>
				<tr>
					<th>ID</th>
					<th>Заголовок</th>
					<th>Дата создания</th>
					<th>Время начала</th>
					<th>Автор</th>
					<th>Категория</th>
					<th>Статус</th>
					<th>Приоритет</th>
					<th>Назначен</th>
				</tr>
			</thead>
			<tbody class='small'>";
			while ($row = mysql_fetch_assoc($sqldata)) {
				echo "<tr class='small ".pcolor($row['priority'])."'><td>".$row['id']."</td>";
				echo "<td><a href='?mode=full&id=".$row['id']."'>".$row['title']."</a></td>";
				echo "<td>".nor_date($row['cr_dtime'])."</td>";
				echo "<td>".nor_date($row['st_dtime'])."</td>";
				echo "<td>".show_capt('users',$row['user_id'])."</td>";
				echo "<td>".show_capt('category',$row['category'])."</td>";
				echo "<td>".show_capt('status',$row['status'])."</td>";
				echo "<td>".show_capt('priority',$row['priority'])."</td>";
				echo "<td>".show_capt('users',$row['performer'])."</td></tr>";
			}echo "</tbody></table>";
	paginator('1');
	mysql_free_result($sqldata);
}

function tag_select($param)	{
	$optgroup = '/optgr/';
	$sqldata = mysql_query ("SELECT * FROM `$param`");
	while ($row = mysql_fetch_assoc($sqldata)){
		if (preg_match ($optgroup, $row['caption'])){
			echo $row['caption'];
		} else {
					if ($row['id'] == $id) {
						echo "<option selected value=".$row['id'].">".$row['caption']."</option>";
					} else {
							echo "<option value=".$row['id'].">".$row['caption']."</option>";
							}}}return 0;
	mysql_free_result($sqldata);
}

function select($id, $param){
	$optgroup = '/optgr/';
	$sqldata = mysql_query ("SELECT * FROM ".$param);
	echo "<select class='form-control' name='".$param."'>";
	while ($row = mysql_fetch_assoc($sqldata)){
		if (preg_match ($optgroup, $row['caption'])){
			echo $row['caption'];
			} else {
					if ($row['id'] == $id) {
						echo "<option selected value=".$row['id'].">".$row['caption']."</option>";
						} else {
								echo "<option value=".$row['id'].">".$row['caption']."</option>";
						}}}echo "</select>";return 0;
	mysql_free_result($sqldata);
}

function select_close($id, $param){
	$optgroup = '/optgr/';
	$sqldata = mysql_query ("SELECT * FROM ".$param);
	echo "<select class='form-control' name='".$param."' disabled>";
	while ($row = mysql_fetch_assoc($sqldata)){
		if (preg_match ($optgroup, $row['caption'])){
			echo $row['caption'];
			} else {
					if ($row['id'] == $id) {
						echo "<option selected value=".$row['id'].">".$row['caption']."</option>";
						}}}echo "</select>";return 0;
	mysql_free_result($sqldata);
}

function tag_user($id){
	$sqldata = mysql_query ("SELECT * FROM `users`");
	echo "<select class='form-control' name='referer_t'>";
	echo "<option selected value=".$id.">".user_cap($id)."</option>";
	while ($row = mysql_fetch_assoc($sqldata)) {
		if ($row['id'] != $id) {
		echo "<option value=".$row['id'].">".$row['caption']."</option>";
		} else { continue; }
	}echo "</select>";return 0;
	mysql_free_result($sqldata);
}

function add_comment($id,$user,$comm){
		$i = count_rows('ticket_comm');$i++;
		$today = date("Y-m-d H:i:s");
		$sqldata="INSERT INTO `ticket_comm` (`id`, `ticket_id`, `user_id`, `text`, `datetime`) VALUES ('$i', '$id', '$user', '".mysql_real_escape_string($comm)."', '$today')";
		$result=mysql_query($sqldata);
		mysql_free_result($sqldata);
}

function save_changes($mass){
		$today = date("Y-m-d H:i:s");
		$sqldata = mysql_query("UPDATE `".DB_TICKET_TABLE."` SET `status` = '".$mass['status']."', `category` = '".$mass['category']."', `priority` = '".$mass['priority']."',`performer` = '".$mass['users']."',`grup_per` = '".$mass['grup']."', `ch_dtime` = '".$today."', `st_dtime`	= '".$mass['st_dtime']."' WHERE `id` = ".$mass['id']);
		header("Location: ticket.php?mode=full&id=".$mass['id']);	
}

/*
*
*Modem functions
*
*/

function show_modem($par){
	$motd = array (
	0 => "<span class='btn btn-danger'>NO</span>",
	1 => "<span class='btn btn-succes'>YES</span>"
	);
	$sqldata = mysql_query("SELECT * FROM `modem` WHERE `shifr` LIKE '%".mysql_real_escape_string($par)."%' or `ip` LIKE '%".mysql_real_escape_string($par)."%' or `addr` LIKE '%".mysql_real_escape_string($par)."%' ");
	print "<br><br><table class='table'><tr><th>Шифр</th><th>IP</th><th>Адрес</th><th>CLI</th><th>WEB</th><td>Edit</td></tr>";
	while ($row = mysql_fetch_assoc($sqldata)){
		print "<tr>
		<td><a href='?mode=full&id=".$row['id']."'>".$row['shifr']."</a></td>
		<td>".$row['ip']."</td>
		<td>".$row['addr']."</td>
		<td>".$motd[$row['cli']]."</td>
		<td>".$motd[$row['web']]."</td>
		<td><a href='?mode=edit&id=".$row['id']."'><i class='fa fa-wrench'></i></a></td>
		</tr>";
	}
}

function show_full_modem($par){
	$sqldata 	= db_fetch_a("SELECT * FROM `modem` WHERE `id` =".mysql_real_escape_string($par));
	$inidata 	= get_instr($sqldata);
	$uptime = snmpget ($sqldata['ip'],$sqldata['snmp_c'],$inidata['UPTIME']);
	$snname = clear_snmp(snmpget ($sqldata['ip'],$sqldata['snmp_c'],$inidata['SNMPNAME']));
	
	print "<h3>Устройство: <b> ".$sqldata['addr']." / ".$snname. "  (". $inidata['DEVICE'].")</b></h3><hr>"
	. "<b>Аптайм: </b> ".ereg_replace("Timeticks: \([0-9]+\)", "", $uptime)
	. "<br><b>IP адрес :</b> ".$sqldata['ip']
	. "<br><b>МАС адрес:</b> ".$sqldata['mac']
	. "<br><b>Комьюнити:</b> ".$sqldata['snmp_c']
	. "<br><b>Версия ПО:</b> ".$sqldata['firmware']
	. "<hr>Состояние портов: <br><br>";
    show_ports($inidata,$sqldata);
	print 	"<hr>Управление устройством<br><br>"
	. 		"<div class='btn-group'>";
	if($inidata['FDB'] == TRUE){
		print "<a class='btn btn-warning' href=modem.php?mode=full&id=".$sqldata['id']."&fdb=ok>Таблица МАС</a>";
	}
	if($inidata['COUNTER'] == TRUE){
	print "<a class='btn btn-primary' href=modem.php?mode=full&id=".$sqldata['id']."&counter=ok>Счетчики</a></div><br><br>";
	}
	}

/*
*SNMP functions
*/

function show_ports($array,$array2){
	$state = array (
	100	=>	'class="btn btn-success btn-mini"',
	10	=>	'class="btn btn-warning btn-mini"',
	0	=>	'class="btn btn-danger btn-mini"',
	1	=>	'class="btn btn-success btn-ls"',
	2	=>	'class="btn btn-danger btn-ls"'
	);
	$c = 1;
	print "<div class='btn-group btn-group-justified'>";
	for ($i = $array['1PORT']; $i <= $array['MPORT']; $i++){
			$request = (clear_snmp(snmpget($array2['ip'],$array2['snmp_c'],$array['STATE'].$i)));
			echo "<a ".$state[$request]." href=modem.php?mode=full&id=".$array2['id']."&port=".$i." role='button'>".$c."</a> ";
			if ($c == 24){
				print "</div><div class='btn-group btn-group-justified'>";
			}
			$c++;	
	}
	print "</div>";
}

function show_ports_detail($array){
	$sqldata = db_fetch_a("SELECT * FROM `modem` WHERE `id` =".mysql_real_escape_string($_GET['id']));
	$ini = get_instr($sqldata);
	$opis = array (
	'PORT'		=>	'Номер порта: ',
	'PORTSP'	=>	'Скорость порта: ',
	'PORTTX'	=>	'Счетчик передачи: ',
	'PORTRX'	=>	'Счетчик приема: ',
	'ERRTX'		=>	'Ошибки на передачу: ',
	'ERRRX'		=>	'Ошибки на прием: '
	);
	if($ini['DEVICE'] == 'Huawei S2326 TP-EI'){
		$info['PORT'] = $array-4;
	} else {
		$info['PORT'] = $array;
	}
	
	$info['PORTSP'] = ((clear_snmp(snmpget($sqldata['ip'],$sqldata['snmp_c'],$ini['PORTSP'].$array)))/$ini['SPRES']).' МБит/сек';
	$info['PORTTX'] = clear_snmp(snmpget($sqldata['ip'],$sqldata['snmp_c'],$ini['PORTTX'].$array));
	$info['PORTRX'] = clear_snmp(snmpget($sqldata['ip'],$sqldata['snmp_c'],$ini['PORTRX'].$array));
	$info['ERRTX'] = clear_snmp(snmpget($sqldata['ip'],$sqldata['snmp_c'],$ini['ERRTX'].$array));
	$info['ERRRX'] = clear_snmp(snmpget($sqldata['ip'],$sqldata['snmp_c'],$ini['ERRRX'].$array));
	print "<br><br><table class='table'>";
	foreach ($info as $key => $value){
		print "<tr><td>".$opis[$key]."</td><td>".$value."</td></tr>";
	}
	print "</table>";
	print "* - на Linksys счетчики ошибок отображают параметр <b>CRC& Align Errors и Fragments</b>";
	
}


function get_instr($par){
	$sysDescr = snmpget($par['ip'], $par['snmp_c'], '1.3.6.1.2.1.1.1.0');	
	$Type = array (
		'module/snmp/DLINK/E1228.nst' 	=> 'DES-1228ME',
		'module/snmp/DLINK/E122828.nst' => 'DES-1210-28/ME',
		'module/snmp/DLINK/E121024.nst' => 'DES-1210-24',
		'module/snmp/DLINK/E121052.nst' => 'DES-1210-52',
		'module/snmp/DLINK/E3028.nst' 	=> 'DES-3028',
		'module/snmp/DLINK/E3052.nst' 	=> 'D-Link DES-3052',
		'module/snmp/DLINK/E320010.nst' => 'DES-3200-10',
		'module/snmp/DLINK/E320018.nst' => 'DES-3200-18',
		'module/snmp/DLINK/E320026.nst' => 'DES-3200-26',
		'module/snmp/DLINK/E3526.nst' 	=> 'DES-3526',
		'module/snmp/DLINK/E110006.nst' => 'DGS-1100-06/ME',
		'module/snmp/DLINK/G121024.nst' => 'DGS-1210-24',		
		'module/snmp/DLINK/G300010.nst' => 'DGS-3000-10TC',
		'module/snmp/DLINK/G310024.nst' => 'DGS-3100-24TG',
		'module/snmp/DLINK/G312024SC.nst' => 'DGS-3120-24SC',
		'module/snmp/DLINK/G312048TC.nst' => 'DGS-3120-48TC',
		'module/snmp/DLINK/G320010.nst' => 'DGS-3200-10',
		'module/snmp/HUAWEI/S2326TPEI.nst' => 'S2326TP-EI',
		'module/snmp/CISCO/SPS224G4.nst' => 'SPS224G4',
		'module/snmp/CISCO/SPS224G4.nst' => '24-port 10/100',
		'module/snmp/SMC/TS8612.nst' => '8 SFP ports + 4 Gigabit',
		'module/snmp/EXTREME/S20024.nst' => 'Summit200-24'
		);	
		foreach ($Type as $k => $v)
		{
			if (stripos($sysDescr, $v) !== false) $ModelID = $k;
		}
		return parse_ini_file($ModelID);
}
	
function cfdb ($str){
	return str_replace(array("INTEGER: ","Gauge32: ", "iso.3.6.1.2.1.17.7.1.2.2.1.2.", "iso.3.6.1.2.1.17.4.3.1.2."), "", $str);
}



function get_fdb($par){
	$fulldata = db_fetch_a("SELECT * FROM `modem` WHERE `id` =".mysql_real_escape_string($par));
	$inidata = get_instr($fulldata);
	$fdb = snmprealwalk($fulldata['ip'],$fulldata['snmp_c'],$inidata['FDBALL']);
	$i = 1;
	switch ($inidata['DEVICE']){ 
			case 'Huawei S2326 TP-EI':
						foreach ($fdb as $key => $value)
							{
								if ((cfdb($value) >= $inidata['1PORT']) && (cfdb($value) < $inidata['MPORT']))

								{
										$fdb2[$i][0] = (cfdb($value)-4);
										$pich = explode(".",cfdb($key));
										$fdb2[$i][1] = cfdb(snmpget($fulldata['ip'],$fulldata['snmp_c'],$inidata['VLAN'].$i));
										$fdb2[$i][2] = "";
										foreach ($pich as $key => $value){
											$mactmp = dechex($value);
											if (strlen($mactmp) == 1) {$mactmp = "0" . $mactmp;}
											$fdb2[$i][2] .= $mactmp;
											if ($key < 5) $fdb2[$i][2] .= ":";
										}
										$i++;
								}
							}
							sksort ($fdb2, 0);
			break;
			default:
						foreach ($fdb as $key => $value)
							{
								if ((cfdb($value) >= $inidata['1PORT']) && (cfdb($value) < $inidata['MPORT']))
								{
								$fdb2[$i][0] = cfdb($value);
								$pich = explode(".",cfdb($key));
								$fdb2[$i][1] = $pich[0];
								$fdb2[$i][2] = "";
								for ($m = 1; $m < 7; $m++)
									{
										$mactmp = dechex($pich[$m]);
										if (strlen($mactmp) == 1) $mactmp = "0" . $mactmp;
										$fdb2[$i][2] .= $mactmp;
										if ($m < 6) $fdb2[$i]['2'] .= ":";
									}
								$i++;	
								}
							}
					sksort ($fdb2, 0);
	}
	
	print "<table class='table table-hover'><tr><th>PORT</th><th>VLAN</th><th>MAC ADDR</th></tr>";
	foreach ($fdb2 as $key => $value){
		print "<tr><td>".$value[0]."</td>";
		print "<td>".$value[1]."</td>";
		print "<td>".$value[2]."</td></tr>";
	}
	print "</table>";
}
	
function get_counter($par)
	{
		$sqldata = db_fetch_a("SELECT * FROM `modem` WHERE `id` =".mysql_real_escape_string($par));
		$inidata = get_instr($sqldata);
		$c = 1;
		for ($m = $inidata['1PORT']; $m <= $inidata['MPORT']; $m++)
			{
				$counter[$c]['PORTTX']	 = clear_snmp(snmpget($sqldata['ip'],$sqldata['snmp_c'],$inidata['PORTTX'].$m));
				$counter[$c]['PORTRX']	 = clear_snmp(snmpget($sqldata['ip'],$sqldata['snmp_c'],$inidata['PORTRX'].$m));
				$counter[$c]['ERRTX']	 = clear_snmp(snmpget($sqldata['ip'],$sqldata['snmp_c'],$inidata['ERRTX'].$m));
				$counter[$c]['ERRRX']	 = clear_snmp(snmpget($sqldata['ip'],$sqldata['snmp_c'],$inidata['ERRRX'].$m));
				$counter[$c]['UCASTTX']	 = clear_snmp(snmpget($sqldata['ip'],$sqldata['snmp_c'],$inidata['UCASTTX'].$m));
				$counter[$c]['UCASTRX']	 = clear_snmp(snmpget($sqldata['ip'],$sqldata['snmp_c'],$inidata['UCASTRX'].$m));
				$counter[$c]['BCASTTX']	 = clear_snmp(snmpget($sqldata['ip'],$sqldata['snmp_c'],$inidata['BCASTTX'].$m));
				$counter[$c]['BCASTRX']	 = clear_snmp(snmpget($sqldata['ip'],$sqldata['snmp_c'],$inidata['BCASTRX'].$m));
				$counter[$c]['MCASTTX']	 = clear_snmp(snmpget($sqldata['ip'],$sqldata['snmp_c'],$inidata['MCASTTX'].$m));
				$counter[$c]['MCASTRX']	 = clear_snmp(snmpget($sqldata['ip'],$sqldata['snmp_c'],$inidata['MCASTRX'].$m));
				$c++;
			}
		print 	"<table class='table table-hover'>"
		.		"<tr><th>PORT</th><th>PORTTX</th><th>PORTRX</th>"
		.		"<th>ERRTX</th><th>ERRRX</th>"
		.		"<th>UCASTTX</th><th>UCASTRX</th>"
		.		"<th>BCASTTX</th><th>BCASTRX</th>"
		.		"<th>MCASTTX</th><th>MCASTTX</th>
				</tr>";
		foreach ($counter as $key => $value){
				print "<tr><td class='info'>".$key."</td>
				<td>".$value['PORTTX']."</td><td>".$value['PORTRX']."</td>
				<td class='danger'>".$value['ERRTX']."</td><td class='danger'>".$value['ERRRX']."</td>
				<td>".$value['UCASTTX']."</td><td>".$value['UCASTRX']."</td>
				<td>".$value['BCASTTX']."</td><td>".$value['BCASTRX']."</td>
				<td>".$value['MCASTTX']."</td><td>".$value['MCASTRX']."</td><tr>";
		}
		print "</table>";
	}
	
?>
