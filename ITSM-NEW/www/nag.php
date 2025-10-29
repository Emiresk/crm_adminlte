<?php

$bks = "&#013;&#010;";

if(isset($_POST['gen_conf'])) {
	
	$conf = $_POST['already'];	
	
	if ($conf == '') {
		if ($_POST['id'] != '') {
			$conf =  '
define host{
use	'.getuse($_POST['caption_mask']).'
host_name	'.$_POST['caption_mask'].$_POST['id'].'
hostgroups	'.getray($_POST['caption_mask']).'
notes latlng:	'.$_POST['cords'].'
alias	'.$_POST['dest'].'
address	'.$_POST['mask'].'.'.$_POST['ipaddr'].'
check_command	check-host-alive
parents	'.$_POST['patern'].'
_WORKER	hostgroups_Bereznyaki
}';
		}
	}
	else {
		$conf .= ($bks.'
define host{
use	'.getuse($_POST['caption_mask']).'
host_name	'.$_POST['caption_mask'].$_POST['id'].'
hostgroups	'.getray($_POST['caption_mask']).'
notes latlng:	'.$_POST['cords'].'
alias	'.$_POST['addres_mask'].''.$_POST['build'].'/п.'.$_POST['parad'].'/'.$_POST['mesto'].'
address	'.$_POST['mask'].'.'.$_POST['ipaddr'].'
check_command	check-host-alive
parents	'.$_POST['patern'].'
_WORKER	hostgroups_Bereznyaki
}');
	}
}




function getray ($type) {
	switch ($type) {
		case "sw-kbz-01-" :
			$result = 'Bereznyaki';
			break;
		case "sw-kbr-01-" :
			$result = 'Borispolsk';
			break;
		case "sw-ksl-01-" :
			$result = 'Solomka';
			break;
	}
	return $result;
}

function getuse ($type) {
	switch ($type) {
		case "sw-kbz-01-" :
			$result = 'generic-bereznyaki-switch';
			break;
		case "sw-kbr-01-" :
			$result = 'generic-boris-switch';
			break;
		case "sw-ksl-01-" :
			$result = 'generic-solomka-switch';
			break;
	}
	return $result;
}
	
?>


<html>
	<head>
		<meta name="google-site-verification" content="76nSpBQii6oRx0KSxc8aJWBMEXcoCPxIwlKCHopserE" />
		<meta http-equiv="X-UA-Compatible" content="IE=edge" />
		<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
		<meta http-equiv="content-type" content="text/html; charset=utf-8" />
			<title>Авторизация</title>
				<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap.min.css" integrity="sha384-1q8mTJOASx8j1Au+a5WDVnPi2lkFfwwEAa8hDDdjZlpLegxhjVME1fgjWPGmkzs7" crossorigin="anonymous">
	</head>
<body>
	<form class="form-horizontal" method="POST">
		<fieldset>	
		<br><br>
<div class="row">		
<div class="form-group">
	<label class="col-md-2 control-label" for="textinput">Префикс</label>  
	<div class="col-md-2">  
	  <select id="selectbasic" name="caption_mask" class="form-control">
		<option value="sw-kbz-01-">Березняки</option>
		<option value="sw-kbr-01-">Борисполь</option>
		<option value="sw-ksl-01-">Соломенко</option>
	  </select>
	</div>
	<label class="col-md-1 control-label" for="textinput">UNIC</label> 
	<div class="col-md-1">
		<input name="id" type="text" placeholder="sw-kbz-01-XXX" class="form-control input-md" required> 
	</div>
</div>


<div class="form-group">
	<label class="col-md-2 control-label" for="textinput">Физ.Адрес</label>  
	<div class="col-md-2">  
	  <select id="selectbasic" name="addres_mask" class="form-control">
		<option value="ул.Серафимовича,">Серафимовича</option>
		<option value="ул.Бучмы,">Бучмы</option>
		<option value="ул.Березняковская,">Березняковская</option>
		<option value="ул.Тычины,">Тычины</option>
		<option value="ул.Дн.Набережная,">Дн.Набережная</option>
	  </select>
	</div>
	<label class="col-md-1 control-label" for="textinput">ФПМ</label> 
	<div class="col-md-1">
		<input name="build" type="text" placeholder="№ Дом" class="form-control input-md" required>
	</div>	
	<div class="col-md-1">
	<input name="parad" type="text" placeholder="Под." class="form-control input-md" required>
	</div>	
	<div class="col-md-1">
	<input name="mesto" type="text" placeholder="Место раз." class="form-control input-md" required>
	</div>	
</div>




<div class="form-group">
	<label class="col-md-2 control-label" for="textinput">IP Адрес</label>  
	<div class="col-md-2">  
	  <select id="selectbasic" name="mask" class="form-control">
		<option value="172.20.232">172.20.232</option>
		<option value="172.20.233">172.20.233</option>
	  </select>
	</div>
	<label class="col-md-1 control-label" for="textinput">IPOCT</label> 
	<div class="col-md-1">
		<input id="textinput" placeholder="172.20.23_.XXX" name="ipaddr" type="text" class="form-control input-md" required>
	</div>
</div>

<div class="form-group">
	<label class="col-md-2 control-label" for="textinput">Главный хост</label>  
		<div class="col-md-2">  
		  <select id="selectbasic" name="patern" class="form-control">
			<option value="">NULL</option>			
			<option value="csw-kbz-03">DLINK3120-24SC (10.5.0.2)</option>
			<option value="csw-kbz-04">DLINK3120-24SC (10.5.0.4)</option>
			<option value="csw-kbz-05">Planet SGSW-24240 (10.5.0.3)</option>
			<option value="csw-kbz-06">ECES4612 (10.5.0.8)</option>
			<option value="csw-kbz-07">DLINK3100-24TG (10.5.0.10)</option>
			<option value="csw-kbz-07">SMC TSX-8612L3 (ECES4612) (10.5.0.106)</option>
		  </select>
		</div>
</div>

<div class="form-group">
	<label class="col-md-2 control-label" for="textinput">Координаты</label>  
	<div class="col-md-3">
		<input id="textinput" name="cords" placeholder="50.XXXXXX, 30.XXXXXX" type="text" class="form-control input-md" required>  
	</div>
</div>

<div class="form-group">
	<label class="col-md-2 control-label" for="singlebutton"></label>
	<div class="col-md-4">
		<button id="singlebutton" name="gen_conf" class="btn btn-primary btn-lm">Сгенерировать</button>
	</div>
</div>

<!-- 2 Block -->

<div class="form-group">
	<label class="col-md-2 control-label" for="textinput">OUT</label>  
	<div class="col-md-6">
		<textarea name="already" type="text" class="form-control input-md" cols="40" rows="15"><?=$conf?></textarea>
	</div>
</div>

	</fieldset>
	</form>
	
</body>
</html>




