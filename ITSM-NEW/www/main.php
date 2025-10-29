<?php

ini_set('display_errors','On');

/**
 * Created by Emiresk.
 * User: svv
 * Date: 2/25/2016
 * Time: 4:28 PM
 */

 
/**
 * Global define
 */

DEFINE ("INC","inc/");
DEFINE ("SYS","system/");
DEFINE ("ACT","action/");
DEFINE ("TPL","templ/");
DEFINE ("MDL","module/");
DEFINE ("DOOR", "</table></div></div></section></div></section></div></body></html>");


/**
 * Global functions
 */

require_once INC . 'db_conf.php';
require_once 'init.d.php';
Rules::Guard();



function set_telegram_message($str) {
	$bot_id  = "250307450:AAHDMcTUe9xU6Ux4QaZJ_d3uV-AJWczyfIc";
	$chat_id = "-136483987";
//	$chat_id = "133479400";
//	$message = urlencode ($str);

	$url = 'https://api.telegram.org/bot' . $bot_id . '/sendMessage?text='.$str.'&chat_id='.$chat_id.'';

	$ch = curl_init();
	curl_setopt($ch, CURLOPT_URL, $url.$str);
	curl_setopt($ch,CURLOPT_RETURNTRANSFER,true);
	curl_setopt($ch, CURLOPT_HEADER, 0);
	curl_exec($ch);
	curl_close($ch);
	return 0;
}

function dbg($i){
	echo "<pre>";
	var_dump ($i);
	echo "</pre>";
}

function sksort(&$array, $subkey="id", $sort_ascending=true) {
    if (count($array))
        $tmp[key($array)] = array_shift($array);

    foreach($array as $key => $val){
        $offset = 0;
        $found = false;
        foreach($tmp as $tmp_key => $tmp_val)
        {
            if(!$found and strtolower($val[$subkey]) > strtolower($tmp_val[$subkey]))
            {
                $tmp = array_merge((array)array_slice($tmp,0,$offset),
                    array($key => $val),
                    array_slice($tmp,$offset)
                );
                $found = true;
            }
            $offset++;
        }
        if(!$found) $tmp = array_merge($tmp, array($key => $val));
    }

    if ($sort_ascending) $array = array_reverse($tmp);
    else $array = $tmp;
}

function trnslt($str) {
    $str = (string) $str;
    $str = function_exists('mb_strtolower') ? mb_strtolower($str) : strtolower($str);
    $str = strtr($str, array('а'=>'a','б'=>'b','в'=>'v','г'=>'g','д'=>'d','е'=>'e','ё'=>'e','ж'=>'j','з'=>'z','и'=>'i', 'й'=>'y', 'к'=>'k','л'=>'l','м'=>'m','н'=>'n','о'=>'o','п'=>'p','р'=>'r','с'=>'s','т'=>'t','у'=>'u', 'ф'=>'f','х'=>'h','ц'=>'c','ч'=>'ch','ш'=>'sh','щ'=>'shch','ы'=>'y','э'=>'e','ю'=>'yu','я'=>'ya','ъ'=>'','ь'=>''));
    return $str;
}

function go($str){
	@header ("Location: " . $str);
}

/**
 * DB functions
 */

function db_fetch_a($str){
	$sqldata = array();
    $sqldata = mysql_query($str) or die(mysql_error());; 
	$sqldata = mysql_fetch_assoc ($sqldata);	
	if ($sqldata == FALSE) $sqldata = 0;
	return $sqldata;
}

function db_count_row($db_table){
     $sqldata	=	db_fetch_a("SELECT COUNT(*) AS id FROM ".$db_table);
     return $sqldata['id'];
}

function db_count_max($db_table){
    $sqldata	=	db_fetch_a("SELECT MAX(id) AS maxid FROM ".$db_table);
    return $sqldata['maxid'];
}

function db_get_caption($db_table,$par){
    $sqldata = db_fetch_a("SELECT `caption` FROM `".$db_table."` WHERE `id` = '".$par."'");
    return $sqldata['caption'];
}

function db_return_division($query){
	return mysql_fetch_assoc ($query);
}

function usercolor($id){
	$sqldata = SqlRow("?s `ucolor` ?f `users` ?w `id` = $id");
	return array_filter($sqldata[0]);
}

function rand_color(){
	
	$Color = 'abcdef0123456789';
	$numChars = strlen($Color);
	$string = '';
	
	for ($i = 0; $i < 8; $i++) {
		$string .= substr($Color, rand(1, $numChars) - 1, 1);
	}
	return $string;
}

/**
 * Data & Time functions
 */

function dt_norm($date,$to=true) {
    $chars = preg_split("/(\s+|!|,)/", $date);
    $data = explode ('-',$chars[0]);
    $time = explode (':',$chars[1]);
    if($to) {
        $result = "<b>".$time[0].":".$time[1]." / ".$data[2].".".$data[1].".".$data[0]."</b>";
    } else {
        $month = array(
            '01'	=>	'Янв','02'	=>	'Фев', '03'	=>	'Марта',
            '04'	=>	'Апр','05'	=>	'Мая', '06'	=>	'Июня',
            '07'	=>	'Июля','08'	=>	'Авг', '09'	=>	'Сент',
            '10'	=>	'Окт','11'	=>	'Ноя', '12'	=>	'Дек');
        $result = $data[2].". ".$month[$data[1]].". ".$data[0]." / ".$time[0].":".$time[1];
    }
    return $result;
}

 /**
 * Login functions
 */

 function login($arr){
	$sqldata =  db_fetch_a("SELECT * FROM `users` WHERE `login` = '".mysql_escape_string(trnslt($arr['login']))."'");
	if($sqldata != 0) {
		$tmphash = md5 (md5 ($arr['passw'] . $sqldata['hash5']));
		if ($tmphash == trim($sqldata['hash'])){
			session_start();
			$_SESSION = $sqldata;
			go ('index.php');
		}
	}
	go ($_SERVER['PHP_SELF']);
 }
 
 function gen_hash($str){
	$tmphash = md5 (md5 ($str . '8O0xWDcXrO'));
	return 	$tmphash;
	}
 
 function create_user($arr){
	
	$hash5 = gen_hash ($arr['login'].$arr['passw']);
	
	$hash = md5 (md5 ($arr['passw'] . $hash5));
	
	$result = mysql_query("
	INSERT INTO  `users` (
		`id` ,
		`login` ,
		`hash` ,
		`hash5` ,
		`caption` ,
		`email` ,
		`access` ,
		`birthday` ,
		`pnumber` ,
		`pnumber2` ,
		`icq` ,
		`home_adr` ,
		`pfoto` ,
		`skype` ,
		`lang`,
		`ucolor`
		) VALUES 
	(
	'NULL',  
	'".$arr['login']."',  
	'".$hash."',    
	'".$hash5."',  
	'".$arr['caption']."',  
	'".$arr['email']."',  
	'1',  
	'".$arr['birthday']."',  
	'".$arr['pnumber']."',  
	'".$arr['pnumber2']."',  
	'0',  
	'".$arr['home_adr']."',  
	'style/img/avatar_2x.png',  
	'".$arr['skype']."',  
	'ru',
	'#".rand_color()."');");
	
	var_dump ($arr);
	return 0;
 }
 
/**
 * Chat functions
 */
 
 
function chat_show_post (){
	$sqldata = mysql_query ("SELECT * FROM `chat`");
	while ($post = mysql_fetch_assoc($sqldata)){
		$sqldata2 = db_fetch_a("SELECT * FROM `users` WHERE `id` = ".$post['uid']);
		print 	'<div class="item"><img src="'.$sqldata2["pfoto"].'" alt="user image" class="online">' ; 
		print	'<p class="message"><a href="profile.php?id='.$sqldata2["id"].'" class="name">'.$sqldata2["caption"].'</a><small class="text-muted pull-right">';
		print	'<i class="fa fa-clock-o"></i> '.dt_norm($post["datetime"]).' <a href="?rem='.$post["id"].'"><i class="fa fa-remove"></i></a></small>';
		print	$post['text'];	
		print	'</p></div>';
	}
}
 
function chat_del_post ($id){
	$sqlquery = mysql_query ("DELETE FROM `chat` WHERE `id` = '".$id."'");
	go ('index.php');
}

function chat_add_post ($str){
	$sqlquery = mysql_query ("INSERT INTO `chat` (`id`, `uid`, `text`, `datetime`) VALUES (NULL, '".$_SESSION['id']."', '".mysql_escape_string(nl2br($str))."', NOW())");
	go ($_SERVER["PHP_SELF"]);
}


 /**
 * Ticket functions
 */
 
 function ticket_valid($id){
	$sqldata = mysql_query("SELECT * FROM `ticket` WHERE `id` = ".mysql_escape_string($id)." LIMIT 1");
	if (mysql_num_rows($sqldata) != 0 ) {
		$ticket = db_return_division($sqldata);
		if ($ticket['status'] != 5){
			include TPL . 'defa.tpl';
			include TPL . 'ticket_show_id.tpl';
		}
		else {
			include TPL . 'defa.tpl';
			include TPL . 'ticket_show_id_close.tpl';
		}
		ticket_show_id($id);
		}
	else {
		go ("ticket.php?error=404&id=".$id);
	}
 }
 

function get_telegram_message ($par,$id,$uid){
	$text = "Новая заявка №$id 
	Создал: ".db_get_caption('users',$uid)."
	Заголовок: ".$par['t_head']."
	Описание: ".$par['t_body']."
	Время начала: ".$par['t_stdtime']."
	Категория: ".db_get_caption('category',$par['t_cat'])."
	Исполнитель: ".db_get_caption('users',$par['t_perf'])."";
	return urlencode ($text);
}


function get_telegram_message_address ($title,$par,$id,$uid){
        $text = "Новая заявка №$id
        Создал: ".db_get_caption('users',$uid)."
        Заголовок: ".$title."
        Описание: ".$par['t_body']."
        Время начала: ".$par['t_stdtime']."
        Категория: ".db_get_caption('category',$par['t_cat'])."
        Исполнитель: ".db_get_caption('users',$par['t_perf'])."";
        return urlencode ($text);
}


function ticket_add_address($par){
	$title = mysql_escape_string($par['t_user_login'])." - ".db_get_caption('street',$par['t_user_street'])." ".mysql_escape_string($par['t_user_build']).'/'.mysql_escape_string($par['t_user_apartm']);
	$sqlquery = "VALUES (NULL, '".$_SESSION['id']."', NOW(), '".mysql_escape_string($par['t_stdtime'])."', NOW(), '".$title."', '".mysql_escape_string(nl2br($par['t_body']))."', '".$par['t_stat']."', '".$par['t_cat']."', '".$par['t_prio']."', '".$par['t_perf']."', '".$par['t_otdl']."')";
	$sqldata = mysql_query ("INSERT INTO `ticket` (`id`, `user_id`, `cr_dtime`, `st_dtime`, `ch_dtime`, `title`, `descr`, `status`, `category`, `priority`, `performer`, `grup_per`) " . $sqlquery);	
	$t = mysql_insert_id(); ticket_add_changes ('2', $t);
	$id = $_SESSION['id'];
	$telegram = get_telegram_message_address ($title,$par,$t,$id);
	set_telegram_message ($telegram);
	go ('ticket.php?mode=full&id='.$t);
}

 function ticket_add_other($par){
	$sqlquery = "VALUES (NULL, '".$_SESSION['id']."', NOW(), '".mysql_escape_string($par['t_stdtime'])."', NOW(), '".$par['t_head']."', '".mysql_escape_string(nl2br($par['t_body']))."', '".$par['t_stat']."', '".$par['t_cat']."', '".$par['t_prio']."', '".$par['t_perf']."', '".$par['t_otdl']."')";
	$sqldata = mysql_query ("INSERT INTO `ticket` (`id`, `user_id`, `cr_dtime`, `st_dtime`, `ch_dtime`, `title`, `descr`, `status`, `category`, `priority`, `performer`, `grup_per`) " . $sqlquery);	
	$t = mysql_insert_id(); ticket_add_changes ('2', $t);
	$id = $_SESSION['id'];
	$telegram = get_telegram_message ($par,$t,$id);
	set_telegram_message ($telegram);
	go ('ticket.php?mode=full&id='.$t);
}
 
function ticket_count($par = '0'){
	$sqlquery = "SELECT COUNT( * ) AS id FROM `ticket` ";
	if ($par == 1) $sqlquery .= "WHERE `status` != '5' AND `status` != '4'"; //Не закрытые и не замороженые
	if ($par == 2) $sqlquery .= "WHERE `status` = '4'"; //Замороженые 
	if ($par == 3) $sqlquery .= "WHERE `status` = '6'"; //Просроченые 
	if ($par == 4) $sqlquery .= "WHERE `status` != '5' AND `performer` = '".$_SESSION['id']."'"; //Назначены на меня и не закрыты 
	if ($par == 5) $sqlquery .= "WHERE `status` != '5' AND `user_id` 	= '".$_SESSION['id']."'"; //Созданы мной и не закрыты
	$sqldata = db_fetch_a($sqlquery);
	echo $sqldata['id'];
}

function ticket_show($par = 'all',$list=0){
	$sqlquery2 = '';
	$sqlquery = "SELECT  * FROM `ticket` ";
	if ($par == 'unclose') 	$sqlquery2 	= "WHERE `status` != '4' AND `status` != '5'";							//Не закрытые и не замороженые
	if ($par == 'freeze') 	$sqlquery2 	= "WHERE `status` = '4'"; 												//Замороженые 
	if ($par == 'expired') 	$sqlquery2 	= "WHERE `status` = '6'"; 												//Просроченые 
	if ($par == 'onme') 	$sqlquery2 	= "WHERE `status` != '5' AND `performer`= '".$_SESSION['id']."'"; 		//Назначены на меня и не закрыты 
	if ($par == 'fromme') 	$sqlquery2	= "WHERE `status` != '5' AND `user_id` 	= '".$_SESSION['id']."'"; 		//Созданы мной и не закрыты
	$sqldata = mysql_query($sqlquery . $sqlquery2 ." ORDER BY `st_dtime` DESC LIMIT ".$list.", 20");
	
	$circle	= array (
		1	=>	"<i class='ion-android-checkbox-blank text-lime'></i>",
		2	=>	"<i class='ion-android-checkbox-blank text-green'></i>",
		3	=>	"<i class='ion-android-checkbox-blank text-aqua'></i>",
		4	=>	"<i class='ion-android-checkbox-blank text-aqua'></i>",
		5	=>	"<i class='ion-android-checkbox-blank text-yellow'></i>",
		6	=>	"<i class='ion-android-checkbox-blank text-red'></i>"
	);
	
	while ($req = mysql_fetch_assoc($sqldata)){
		echo "<tr><td><a href='?mode=full&id=".$req['id']."'>".$circle[$req['status']]."</a></td><td><b><a href='?mode=full&id=".$req['id']."'>".$req['id']."</a></b></td><td>".db_get_caption('users',$req['user_id'])."</td><td>".dt_norm($req['cr_dtime'],1)."</td><td>".$req['title']."</td>"
			.	"<td>".db_get_caption('priority',$req['priority'])."</td><td>".db_get_caption('category',$req['category'])."</td><td>".db_get_caption('users',$req['performer'])."</td><td>".dt_norm($req['st_dtime'],1)."</td></tr>";
	}
	ticket_paginator($sqlquery2,$par);
	echo DOOR;
}

function ticket_show_id($par){
	$sqldata = mysql_query("SELECT  * FROM `ticket` WHERE `id` = " . $par);
	$req = mysql_fetch_assoc($sqldata);	
	return ($req);
}

function ticket_paginator($par = 0, $par2){
	$sqldata = db_count_row ('ticket ' . $par);
	$sqldata = (int) $sqldata;
	$p1 = 1;
	$p2 = 0;
	$pages = '';	
	if($sqldata >= 21) {
		$req = (int) ceil($sqldata/20);
		echo "<center><ul class='pagination pagination-sm'><li><a href=ticket.php?mode=list&view=".$par2."&page=". ($_GET['page'] - 20) ."><i class='ion-android-arrow-dropleft'></i> Туда</a></li>";
		while ($p1 <= $req){
				$pages = (20 * $p2);
				if ($_GET['page'] == $pages) { 
					echo "<li class='active'><a href=ticket.php?mode=list&view=".$par2."&page=".$pages.">".$p1."</a></li>";
				} else {
					echo "<li><a href=ticket.php?mode=list&view=".$par2."&page=".$pages.">".$p1."</a></li>";
				}
				$p1++; $p2++;
				}
		if ($_GET['page'] > ($req * 20)){
			echo "<li><a href=''><i class='ion-android-arrow-dropright'></i> Сюда</a></li></ul></center>";
		}
		else {
			echo "<li><a href=ticket.php?mode=list&view=".$par2."&page=". ($_GET['page'] + 20) ."><i class='ion-android-arrow-dropright'></i> Сюда</a></li></ul></center>";
		}
	} 
}

function ticket_count_par($str){
	$sqlquery = "SELECT COUNT( * ) AS `id` FROM ";
	if ($str == 'atc') 	$par = "`attach`";
	if ($str == 'com') 	$par = "`ticket_comment`";
	if ($str == 'his') 	$par = "`ticket_history`";
	$sqldata = db_fetch_a($sqlquery . $par . "WHERE `tid` = " . $_GET['id']);
	return $sqldata['id'];
}

function ticket_add_attach($str){
	$plane = '/attach/';
	$sqldata =  mysql_query("INSERT INTO `attach` (`id`, `uid`, `tid`, `text`, `datetime`, `route`, `size`) VALUES (NULL, '".$_SESSION['id']."', '".$_GET['id']."', '".$str['name']."', NOW(), '".$plane.$str['name']."' , '".$str['size']."')");
	ticket_add_changes (4);
	}
	
function ticket_show_attach($str){
	$sqldata =  mysql_query("SELECT * FROM `attach` WHERE `tid` = ".$_GET['id']." ORDER BY `datetime` DESC");
	echo "<table class='table table-hover table-striped'>";
	while ($post = mysql_fetch_assoc($sqldata)){
		echo "<tr><td>".$post['text']."</td><td>Добавлено: ".dt_norm($post['datetime'])."</td><td>Размер: ".ceil ($post['size'] / 1024)." КБайт</td><td><a href='".$post['route']."' download>Скачать</a></td></tr>";
	}
	echo "</table>";
}

function ticket_show_comm($par){
	$sqldata = mysql_query ("SELECT * FROM `ticket_comment` WHERE `tid` = ".mysql_escape_string($par)." ORDER BY `datetime` DESC");
	while ($post = mysql_fetch_assoc($sqldata)){ 
		$sqldata2 = db_fetch_a("SELECT * FROM `users` WHERE `id` = ".$post['uid']);
		print 	'<div class="item"><img src="'.$sqldata2["pfoto"].'" alt="user image" class="online">' ; 
		print	'<p class="message"><a href="profile.php?id='.$sqldata2["id"].'" class="name">'.$sqldata2["caption"].'</a><small class="text-muted pull-right">';
		print	'<i class="fa fa-clock-o"></i> '.dt_norm($post["datetime"]).'</small>';
		print	$post['text'];	
		print	'</p></div>';
	}
}

function ticket_add_comm(){
	$sqlquery = mysql_query ("INSERT INTO `ticket_comment` (`id`, `tid`, `uid`, `text`, `datetime`) VALUES (NULL, '".$_GET['id']."', '".$_SESSION['id']."', '".mysql_escape_string($_POST['tick_mess'])."', NOW())");
	ticket_add_changes (5);
}

function ticket_save($par){
	$sqldata2 = db_fetch_a("SELECT `st_dtime`, `status`, `category`, `priority`,`performer` FROM `ticket` WHERE `id` = '".$par['tid']."'") or die("Invalid query: " . mysql_error());	
	$changes = array_diff_assoc($sqldata2,$par);
	$sqldata = mysql_query("UPDATE `ticket` SET `status` = '".$par['status']."', `category` = '".$par['category']."', `priority` = '".$par['priority']."',`performer` = '".$par['performer']."', `ch_dtime` = NOW(), `st_dtime`	= '".$par['stdtime']."' WHERE `id` = ".$par['tid']);
	ticket_add_changes($changes);
}

function ticket_close(){
	$ticket = db_fetch_a("SELECT * FROM `ticket` WHERE `id` = ".$_GET['id']);
	if ($ticket['status'] != '5'){
		$sqlquery = mysql_query ("UPDATE `ticket` SET `status` = '5' WHERE `id` = ".$_GET['id']);
		ticket_add_changes (3);
	}
}

function ticket_open($id){
	$sqlquery = mysql_query ("UPDATE `ticket` SET `status` = '1' WHERE `id` = ".$id);
	ticket_add_changes ('1');
}

function ticket_add_changes($t_id,$t = NULL){
	if ($_GET['id'] == NULL) $_GET['id'] = $t;	
	
	$type = array (
		"1"	=>	"<span class='text-aqua'>Открыл заявку</span>",
		"2"	=>	"<span class='text-lime'>Добавил заявку</span>",
		"3"	=>	"<span class='text-red'>Закрыл заявку</span>",
		"4"	=>	"<span class='text-blue'>Добавил к заявке файл</span>",
		"5"	=>	"<span class='text-blue'>Добавил комментарий к заявке</span>",
		"st_dtime" 	=>	"<span class='text-orange'>Переназначил время заявки</span>",
		"status" 	=>	"<span class='text-olive'>Изменил статус заявки</span>",
		"category"	=>	"<span class='text-maroon'>Изменил категорию заявки</span>",
		"priority" 	=> 	"<span class='text-purple'>Изменил приоритет заявки</span>",
		"performer" => 	"<span class='text-navy'>Переназначил исполнителя заявки</span>");
	
	if (is_array ($t_id)) {
		foreach ($t_id as $key => $value){
			$sqlquery =  mysql_query("INSERT INTO `ticket_history` (`id` ,`uid` ,`tid` ,`type`, `datetime`) VALUES (NULL , '".$_SESSION['id']."', '".$_GET['id']."', '".mysql_escape_string($type[$key])."', NOW())");
		}
	}
	else {
		$sqlquery =  mysql_query("INSERT INTO `ticket_history` (`id` ,`uid` ,`tid` ,`type`, `datetime`) VALUES (NULL , '".$_SESSION['id']."', '".$_GET['id']."', '".$type[$t_id]."', NOW())");
	}
	}

function ticket_show_changes(){
	$sqldata =  mysql_query("SELECT * FROM `ticket_history` WHERE `tid` = ".$_GET['id']." ORDER BY `datetime` DESC");
	echo "<table class='table table-hover table-striped'><tr><td>Пользователь</td><td>Действие</td><td>Время применения изменения</td></tr>";
	while ($post = mysql_fetch_assoc($sqldata)){
		echo "<tr><td><b>".db_get_caption('users',$post['uid'])."</b></td><td><b>".$post['type']."</b></td><td>".dt_norm($post['datetime'])."</td></tr>";
	}
	echo "</table>";
}

function ticket_find_query($query,$list=0){
	$sqlquery2 = "DESC LIMIT ".$list.", 20";
	$sqlquery = ("SELECT * FROM `ticket` WHERE 
				`id` LIKE '%$query%' OR
				`title` LIKE '%$query%' OR 
				`descr` LIKE '%$query%'
				ORDER BY `id` ");
	// $var = $query;
	$sqldata = mysql_query ($sqlquery . $sqlquery2);
	$sqlcountquery = mysql_num_rows (mysql_query($sqlquery));
	echo "<table class='table table-hover table-striped'><tr>
	<td>id</td>
	<td>Заголовок</td>
	<td>Комментарий</td>
	</tr>";
		while ($post = mysql_fetch_assoc ($sqldata)){
			echo "<tr><td><a href='ticket.php?mode=full&id=".$post['id']."'>".$post['id']."</a></td><td>".$post['title']."</td><td>".$post['descr']."</td></tr>";				
		}
	echo "</table>";
	ticket_query_paginator($sqlcountquery,$query);
	echo DOOR;
}

function ticket_query_paginator($sqlcountquery,$query){

	if($sqlcountquery >= 21) {	
		$p1 = 1;
		$p2 = 0;
		$req = (int) ceil($sqlcountquery/20);
		echo "<center><ul class='pagination pagination-sm'><li><a href=ticket.php?mode=find&query=".$query."&page=". ($_GET['page'] - 20) ."><i class='ion-android-arrow-dropleft'></i> Туда</a></li>";
		
		while ($p1 <= $req){
				$pages = (20 * $p2);
				if ($_GET['page'] == $pages) { 
					echo "<li class='active'><a href=ticket.php?mode=find&query=".$query."&page=".$pages.">".$p1."</a></li>";
				} else {
					echo "<li><a href=ticket.php?mode=find&query=".$query."&page=".$pages.">".$p1."</a></li>";
				}
				$p1++; $p2++;
				}
		if ($_GET['page'] > ($req * 20)){
			echo "<li><a href=''><i class='ion-android-arrow-dropright'></i> Сюда</a></li></ul></center>";
		}
		else {
			echo "<li><a href=ticket.php?mode=find&query=&page=". ($_GET['page'] + 20) ."><i class='ion-android-arrow-dropright'></i> Сюда</a></li></ul></center>";
		}
	} 
	
}


 /**
 *	Build Select list
 */
 
 function select_tag($par,$id = NULL){	
	$optgroup = '/optgr/';
	$sqldata =  mysql_query("SELECT * FROM `". mysql_escape_string($par). "`") or die("Invalid query: " . mysql_error());	
	while ($row = mysql_fetch_assoc($sqldata)){
		if (preg_match ($optgroup, $row['caption'])){
			echo $row['caption'];
		} else {
			if (($id != NULL) && ($row['id'] == $id)){
				echo "<option selected value=".$row['id'].">".$row['caption']."</option>";
			}
			else {
				echo "<option value=".$row['id'].">".$row['caption']."</option>";
				}
		}
	}	
}

 /**
  * Class 
  */

    function Placeholder($str){
        $placeholders = array (
            "?s*"   =>  "SELECT * FROM ",
            "?s"    =>  "SELECT",
            "?f"    =>  "FROM",
            "?o"    =>  "ORDER BY",
            "?w"    =>  "WHERE",
            "?l"    =>  "LIKE",
            "?b"    =>  "BETWEEN",
            "?c*"   =>  "COUNT(*)",
            "?i"    =>  "INSERT INTO",
            "?u"    =>  "UPDATE",
            "?d"    =>  "DELETE",
            "?A"    =>  "ASC",
            "?D"    =>  "DESC",
            "_a"    =>  "AND",
            "_o"    =>  "OR",
            "#z"    =>  "00:00:00",
	    "#h"	=>	"23:59:59"
            );
        return strtr($str, $placeholders);
    }
    
    function SqlOneRow($que){
        $sql = mysql_query (Placeholder($que));
        $sql =  mysql_fetch_assoc($sql);
        return $sql;        
    }
    
    function SqlRow($que){
        $sql = mysql_query (Placeholder($que));
        while ($row[] = mysql_fetch_assoc($sql));
        return $row;       
    }
	
	function SqlRow2($que){
        $sql = (Placeholder($que));
        return $sql;       
    }

 /**
 *	
 */

function get_vendor ($sysDescr) {
    $request = '';
    $Type = array (
	'DES-1228ME'	=>	'DLink DES-1228/ME',
	'DES-1210-28/ME'=>	'DLink DES-1228/ME',
	'DES-1210-28'	=>	'DLink DES-1210-28',
	'DES-1210-52'	=>	'DLink DES-1210-52',
	'DES-3028'	=>	'DLink DES-3028',
	'DES-3052'	=>	'DLink DES-3052',
	'DES-3200-10'	=>	'DLink DES-3200-10',
	'DES-3200-18'	=>	'DLink DES-3200-18',
	'DES-3200-26'	=>	'DLink DES-3200-26',
	'DES-3526'	=>	'DLink DES-3526',
	'DGS-1100-06/ME'=>	'DLink DGS-1100-06/ME',
	'DGS-1210-24'	=>	'DLink DGS-1210-24',
	'DGS-3000-10TC'	=>	'DLink DGS-3000-10TC',
	'DGS-3100-24TG'	=>	'DLink DGS-3100-24TG',
	'DGS-3120-24SC'	=>	'DLink DGS-3100-24SC',
	'DGS-3120-48TC'	=>	'DLink DGS-3100-48TC',
	'DGS-3200-10'	=>	'DLink DGS-3200-10',
	'S2326TP-EI'	=>	'Huawei S2326TP-EI',
	'SPS224G4'	=>	'Linksys SPS224G4',
	'24-port 10/100'=>	'Linksys SPS224G4',
	'ECS3510-28T'   =>      'EdgeCore ECS3510-28T',
	'8 SFP ports + 4 Gigabit'=>	'SMC TS8612L3',
	'Summit200-24'	=>	'eXtreme Summit 200-24');
    foreach ($Type as $key => $value)
    {
	if (stripos($sysDescr, $key) !== false) $request = $value;
    }
    return $request;
}

function get_instr($par){
    $sysDescr = snmp2_get($par['ipaddress'], $par['snmp'], '1.3.6.1.2.1.1.1.0');
    $Type = array (
	'DES-1228ME'	=>	'DLINK/E1228.nst',
	'DES-1210-28/ME'=>	'DLINK/E122828.nst',
	'DES-1210-28'	=>	'DLINK/E121028.nst',
	'DES-1210-52'	=>	'DLINK/E121052.nst',
	'DES-3028'		=>	'DLINK/E3028.nst',
	'DES-3052'		=>	'DLINK/E3052.nst',
	'DES-3200-10'	=>	'DLINK/E320010.nst',
	'DES-3200-18'	=>	'DLINK/E320018.nst' ,
	'DES-3200-26'	=>	'DLINK/E320026.nst',
	'DES-3526'		=>	'DLINK/E3526.nst',
	'DGS-1100-06/ME'=>	'DLINK/G110006.nst',
	'DGS-1210-24'	=>	'DLINK/G121024.nst',
	'DGS-3000-10TC'	=>	'DLINK/G300010.nst',
	'DGS-3100-24TG'	=>	'DLINK/G310024.nst',
	'DGS-3120-24SC'	=>	'DLINK/G312024SC.nst',
	'DGS-3120-48TC'	=>	'DLINK/G312048TC.nst',
	'DGS-3200-10'	=>	'DLINK/G320010.nst',
	'S2326TP-EI'	=>	'HUAWEI/S2326TPEI.nst',
	'SPS224G4'		=>	'CISCO/SPS224G4.nst',
	'24-port 10/100'=>	'CISCO/SPS224G4.nst',
	'ECS3510-28T'     =>  'SMC/3510.nst',
	'8 SFP ports + 4 Gigabit'=>	'SMC/TS8612.nst',
	'Summit200-24'	=>	'EXTREME/S20024.nst');
    foreach ($Type as $key => $value)
    {
	if (stripos($sysDescr, $key) !== false) $ModelID = $value;
    }
    return parse_ini_file ("module/snmp/".$ModelID);
}


function get_head_info ($par){

    $sqldata =  mysql_query("SELECT `id`,`ipaddress`,`hostname`,`alias`,`snmp` FROM `switch` WHERE `id` = '".mysql_escape_string($par)."' LIMIT 1");
    $sqldata = mysql_fetch_assoc($sqldata);
    $request = $sqldata;

    $sysDescr = snmp2_get($sqldata['ipaddress'], $sqldata['snmp'], '1.3.6.1.2.1.1.1.0');
    $temp = snmp2_get($sqldata['ipaddress'], $sqldata['snmp'], '1.3.6.1.2.1.1.3.0');
    $request['uptime'] = preg_replace('@Timeticks: \(\d+\) @',"", $temp);
    $request['model'] = get_vendor($sysDescr);
    return $request;
}

function get_port_state($array,$array2){
    $state = array (
	100	=>	'class="btn btn-success btn-mini"',
	10	=>	'class="btn btn-warning btn-mini"',
	0	=>	'class="btn btn-danger btn-mini"',
	1	=>	'class="btn btn-success btn-ls"',
	2	=>	'class="btn btn-danger btn-ls"',
	7	=>	'class="btn btn-danger btn-ls"'
    );
    $c = 1;
    print "<div class='btn-group btn-group-justified'>";
    for ($i = $array['1PORT']; $i <= $array['MPORT']; $i++){
	$request = (clear_snmp(snmp2_get($array2['ipaddress'],$array2['snmp'],$array['STATE'].$i)));
	echo "<a ".$state[$request]." href=switch.php?mode=full&id=".$array2['id']."&port=".$i." role='button'>".$c."</a> ";
	if ($c == 24){
	    print "</div><div class='btn-group btn-group-justified'>";
	}
	$c++;
    }
    print "</div>";
}

function get_vendor_id ($mac) {
    /*$vendor = 'Not Found';
    $url = "http://api.macvendors.com/" . urlencode($mac);
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    $vendor = curl_exec($ch);
    if(!$vendor){
	$vendor = "Not found";
    }
	*/
	$vendor = 'Функция отключена';
    return $vendor;
}

function clear_snmp($s) {
    $s = str_replace(array("STRING: ", "HUAWEI, Quidway Series,", "INTEGER: ", "Gauge32: ", "Timeticks: ", "Hex-STRING: ", "Counter32: ", '"'), "", $s);
    $s = trim($s);
    return $s;
}

function cfdb ($str){
    return str_replace(array("INTEGER: ","Gauge32: ", "iso.3.6.1.2.1.17.7.1.2.2.1.2.", "iso.3.6.1.2.1.17.4.3.1.2."), "", $str);
}

function get_sys_info ($par) {
    $inidata = get_instr($par);
    get_port_state ($inidata,$par);
    
    print "</div>
	</div>
    <div class='box box-primary'>
	<div class='box-header'>";
		
    if($inidata['FDB'] == TRUE){
		print "<a class='btn btn-warning' href=switch.php?mode=full&id=".$par['id']."&who=fdb>Таблица МАС</a>";
    }
	
    if($inidata['COUNTER'] == TRUE){
		print "<a class='btn btn-primary' href=switch.php?mode=full&id=".$par['id']."&who=cfp>Счетчики</a>";
    }
	
    if (isset($_GET['who']) && $_GET['who'] == 'fdb'){
		get_fdb($inidata,$par);
	}
	
    if (isset($_GET['who']) && $_GET['who'] == 'cfp'){
		get_counter($inidata,$par);
	}
	
	if (isset($_GET['change']) && $_GET['change'] != NULL){
		switch ($_GET['change']) {
			case 'vlan':
				include TPL . 'set_port_vlan.tpl';
			break;
			case 'cablediag':
				@cable_diag_port($inidata,$par);
			break;
			case 'state':
				@change_state_port($inidata,$par);
			break;
			default:
				go ('error.php?error=500');
			break;
		}
	}
	

	
	if(isset($_GET['port']) && $_GET['port'] != NULL){
		print "<a class='btn btn-info' href=switch.php?mode=full&id=".$par['id']."&port=".$_GET['port']."&change=vlan>VLAN</a>";
		print "<a class='btn btn-danger' href=switch.php?mode=full&id=".$par['id']."&port=".$_GET['port']."&change=cablediag>CABLEDIAG</a>";
		print "<a class='btn btn-success' href=switch.php?mode=full&id=".$par['id']."&port=".$_GET['port']."&change=state>STATE</a>";
	}
	print "</div>";
}
 
function get_fdb($inidata,$fulldata){
    
    $fdb = snmp2_real_walk($fulldata['ipaddress'],$fulldata['snmp'],$inidata['FDBALL']);	$fdb2 = '';	
    $i = 1;		if ( $inidata['DEVICE'] == 'Huawei S2326 TP-EI') {		foreach ($fdb as $key => $value) {			if ((cfdb($value) >= $inidata['1PORT']) && (cfdb($value) < $inidata['MPORT'])) {				$pich = explode(".",cfdb($key));				$fdb2[$i][2] = "";			}		}		sksort ($fdb2, 0);	}	else {		foreach ($fdb as $key => $value) {			if ((cfdb($value) >= $inidata['1PORT']) && (cfdb($value) < $inidata['MPORT'])) {				$pich = explode(".",cfdb($key));				$fdb2[$i][2] = "";			}		}	    sksort ($fdb2, 0);	}

    print   "<br><br><table class='table table-hover table-striped small'>" .
	    "<tr>
	    <th>Номер порта</th>
	    <th>VLAN На порту</th>
	    <th>DESCR</th>
	    <th>MAC на порту</th>
	    <th>Вендор устройства</th>
	    </tr>";
	    
    foreach ($fdb2 as $key => $value){
	print "<tr><td>".$value[0]."</td>";
	print "<td>".$value[1]."</td>";
	print "<td>".$value[3]."</td>";
	print "<td class='success'><b>".$value[2]."</b></td>";
	print "<td>".get_vendor_id($value[2])."</td>";
    }
    print "</table>";
}


function get_counter($inidata,$par)
{
    $c = 1;
    for ($m = $inidata['1PORT']; $m <= $inidata['MPORT']; $m++)
    {
	$counter[$c]['PORTTX']	 = clear_snmp(snmp2_get($par['ipaddress'],$par['snmp'],$inidata['PORTTX'].$m));
	$counter[$c]['PORTRX']	 = clear_snmp(snmp2_get($par['ipaddress'],$par['snmp'],$inidata['PORTRX'].$m));
	$counter[$c]['ERRTX']	 = clear_snmp(snmp2_get($par['ipaddress'],$par['snmp'],$inidata['ERRTX'].$m));
	$counter[$c]['ERRRX']	 = clear_snmp(snmp2_get($par['ipaddress'],$par['snmp'],$inidata['ERRRX'].$m));
	$counter[$c]['UCASTTX']	 = clear_snmp(snmp2_get($par['ipaddress'],$par['snmp'],$inidata['UCASTTX'].$m));
	$counter[$c]['UCASTRX']	 = clear_snmp(snmp2_get($par['ipaddress'],$par['snmp'],$inidata['UCASTRX'].$m));
	$counter[$c]['BCASTTX']	 = clear_snmp(snmp2_get($par['ipaddress'],$par['snmp'],$inidata['BCASTTX'].$m));
	$counter[$c]['BCASTRX']	 = clear_snmp(snmp2_get($par['ipaddress'],$par['snmp'],$inidata['BCASTRX'].$m));
	$counter[$c]['MCASTTX']	 = clear_snmp(snmp2_get($par['ipaddress'],$par['snmp'],$inidata['MCASTTX'].$m));
	$counter[$c]['MCASTRX']	 = clear_snmp(snmp2_get($par['ipaddress'],$par['snmp'],$inidata['MCASTRX'].$m));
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

function get_info_port($switchid, $portid)
{
    $par = mysql_query("SELECT `id`,`ipaddress`,`hostname`,`alias`,`snmp` FROM `switch` WHERE `id` = '".mysql_escape_string($switchid)."' LIMIT 1");
    $par = mysql_fetch_assoc($par);
   
    $inidata = get_instr($par);
    
    $outdata['vlan'] = clear_snmp(snmp2_get($par['ipaddress'],$par['snmp'],$inidata['VLAN'].$portid));
    $outdata['TXOK'] = clear_snmp(snmp2_get($par['ipaddress'],$par['snmp'],$inidata['PORTTX'].$portid));
    $outdata['RXOK'] = clear_snmp(snmp2_get($par['ipaddress'],$par['snmp'],$inidata['PORTRX'].$portid));
    $outdata['state'] = clear_snmp(snmp2_get($par['ipaddress'],$par['snmp'],$inidata['STATE'].$portid));
    
    $fdb = snmp2_real_walk($par['ipaddress'],$par['snmp'],$inidata['FDBALL']);
    foreach ($fdb as $key => $value){
    	if (cfdb($value) == $portid){  
    		print $key.$value . "<br>"	;
   		}
   	}
    return $outdata;
    
}

?>
