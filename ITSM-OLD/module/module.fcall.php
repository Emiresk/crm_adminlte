<?php 
require_once("inc/config.php");
require_once("inc/func.php");

function fcall_ticket($a){
	if($a != NULL){
	$sql = mysql_query("SELECT `id`,`title`,`descr`,`st_dtime` FROM `".DB_TICKET_TABLE."` WHERE `st_dtime` LIKE '%$a%' AND `status` != '5' order by `st_dtime`");
	$i = 0;
	$req = array();
	while ($row = mysql_fetch_assoc($sql)){
		$i++;
		$req[$a][$i]  = $row['id']; 
		$req[$a][$i] .= "|".$row['title']; 
		$req[$a][$i] .= "|".$row['descr'];
		$req[$a][$i] .= "|".$row['st_dtime'];
		
	}
	return $req;
	} 	
}


function open_calendar(){
	$max_day = date('t');
	$count_day = '1';
	$num = '0';
	for($i = 0; $i < 7; $i++){
        $dayofweek = date('w', mktime(0, 0, 0, date('m'), $count_day, date('Y')));
		$dayofweek = $dayofweek - 1;
		if($dayofweek == -1){
				$dayofweek = 6;
		}
		if($dayofweek == $i){
			$week[$num][$i] = $count_day;
			$count_day++;
		} else {
			$week[$num][$i] = "";
				}
	}

	while(true){
	$num++;
    for($i = 0; $i < 7; $i++)
    {
      $week[$num][$i] = $count_day;
      $count_day++;
      if($count_day > $max_day) break;
    }
    if($count_day > $max_day) break;
  } 
	echo "<div class='calendar' data-toggle='calendar'>";
	$date = date("Y-m");
	$date .= "-";
	foreach ($week as $key => $value){
		echo "<div class='row'>";
		foreach ($value as $key => $days){
			if($days == NULL){
				$dtz = '';}
			elseif($days < '10'){
				$dtz = $date."0".$days;} 
				else {
					$dtz = $date.$days;}
					if($key == 5 || $key == 6){
						$vih = 'style=background-color:#FF6A6A;';} 
						// $vih = 'style=background-color:#ec971f;';} 
						else{
							$vih = 'style=background-color:#DCDCDC;';
						}
						$ti = fcall_ticket($dtz);
						if($dtz != NULL){
							echo "<div class='col-xs-12 calendar-day' ".$vih." >";
							foreach ($ti as $key => $val){
								$z = 0;
								$mana = count($val);
								foreach($val as $ke => $va){
									if($z != 4){
									$data = explode("|", $va);
									$tim = explode(" ", $data[3]);
									echo "<div class='events'>
											<div class='event'>
												<h4>".$tim[1]." ".$data[1]."</h4>
													<div class='desc'>
														<p>".$data[2]."</p>
													</div>
												<div class='datetime'>
														
														<span class='glyphicon glyphicon-time'></span> ".$data[3]."<br>
												<a href=ticket.php?mode=full&id=".$data[0]." class='btn btn-info'>Перейти</a></div>
											</div>
										</div>";
									$z++;	
									} else {
									echo "<div class='events'>
									<div class='event'>
												<span class='btn btn-success btn-xs'>".$mana."+</span>
									</div></div>";
										break;}
									}
							}
							echo "<time datetime=".$dtz."><a href='?mode=fullday&day=".$dtz."' class='btn btn-default btn-xs'><b>".$days."</b></a></time>
							</div>";
						}else{
							echo "<div class='col-xs-12 calendar-day' ".$vih.">
							</div>";
						}
		}
		 echo "</div>";
	}
}

function call_on_day($day){
	$sql = mysql_query("SELECT * FROM `".DB_TICKET_TABLE."` WHERE `st_dtime` LIKE '%".$day."%' AND `status` != 5 ORDER BY `st_dtime` ASC");
	echo "<table class='table table-striped'>
			<thead>
				<tr>
					<th>ID</th>
					<th>Время начала</th>
					<th>Категория</th>
					<th>Статус</th>
					<th>Приоритет</th>
					<th>Назначен</th>
				</tr>
			</thead>
			<tbody class='small'>";
			while ($row = mysql_fetch_assoc($sql)) {
				echo "<tr class=".pcolor($row['priority'])."><td><a href='ticket.php?mode=full&id=".$row['id']."'>".$row['id']."</a></td>";
				echo "<td>".nor_date($row['st_dtime'])."</td>";
				echo "<td>".show_capt('category',$row['category'])."</td>";
				echo "<td>".show_capt('status',$row['status'])."</td>";
				echo "<td>".show_capt('priority',$row['priority'])."</td>";
				echo "<td>".show_capt('users',$row['performer'])."</td></tr>";
			}echo "</tbody></table>";

}


?>
