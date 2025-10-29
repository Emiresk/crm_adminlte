<?php

/*
 *	Ajax find ticket
 *	Autor: svv
 *	Date: 4.03.16 
 */

require_once "inc/db_conf.php";

 class WCall 
 {
 
	public $month = array(
		"1"	=>	"Январь",
		"2"	=>	"Февраль",
		"3"	=>	"Март",
		"4"	=>	"Апрель",
		"5"	=>	"Май",
		"6"	=>	"Июнь",
		"7"	=>	"Июль",
		"8"	=>	"Август",
		"9"	=>	"Сентябрь",
		"10"=>	"Октябрь",
		"11"=>	"Ноябрь",
		"12"=>	"Декабрь");
		
	public $monthy = array(
		"1"	=>	"Января",
		"2"	=>	"Февраля",
		"3"	=>	"Марта",
		"4"	=>	"Апреля",
		"5"	=>	"Мая",
		"6"	=>	"Июня",
		"7"	=>	"Июля",
		"8"	=>	"Августа",
		"9"	=>	"Сентября",
		"10"=>	"Октября",
		"11"=>	"Ноября",
		"12"=>	"Декабря");
		
	public function select_nav(){
		echo "<form method='GET'>";
		echo "<select name='month' class='btn'>";
			foreach ($this->month as $key => $value){
				echo "<option value=$key>$value</option>";
			}
		echo "</select><select name='year' class='btn'>";
			for ($y = 16; $y < 30 ; $y++){
				echo "<option value=20$y>20$y</option>";
			}
		echo "</select><input type='submit' class='btn btn-success' value='Перейти'></form>";
	}
    
	
	
    private function offwork($d){
        if ($d == 5 || $d == 6) $z = 'style=background-color:#A60000;>';
        else $z = 'style=background-color:#fffffa;>';
        return $z;
    }
	
	
	private function ucol($col){
		$circle	= "<i class='ion-android-checkbox-blank' style='color:".$col.";'></i>";
		return $circle;
    }
	
	private function event_this_day($god, $mes, $den, $sta){
		switch ($sta){
			case 'freeze':
				$sta = "`status` = '4'";
			break;
			case 'unclose':
				$sta = "`status` != '4' AND `status` != '5'";
			break;
			case 'expired':
				$sta = "`status` = '6'";
			break;
			default:
				$sta = "`status` != '4' AND `status` != '5'";
			break;
		}
		
		if (strlen($mes) == 1) $mes = "0" . $mes;
		if (strlen($den) == 1) $den = "0" . $den;
		
		$r[0] = $god. "-" .$mes. "-".$den." #z";
		$r[1] = $god. "-" .$mes. "-".$den." #h";	
		
		$temp =  SqlRow("?s `id`,`st_dtime`,`title`,`descr`, `performer` FROM `ticket` ?w `st_dtime` ?b  '".$r[0]."' _a '".$r[1]." ' _a ".$sta."  ?o `st_dtime` ?A");

		$this->clear_str($temp);
    }
	
	private function clear_str($arr){
		$message = NULL;
		$i=0;
		$acd = count($arr);
		if ($acd > 5) $message = "<span class='btn btn-success btn-xs'>".$acd."+</span>";
		foreach ($arr as $key => $value){		
			if ($value != NULL){
				if ($i < 5){
				$ucol = usercolor($value['performer']);	
				$temp = explode (" ", $value['st_dtime']);	
					echo "<div class='events'>
							<div class='event'>
								<h4>".$this->ucol($ucol['ucolor'])."<a href='ticket.php?mode=full&id=".$value['id']."'> ".$temp[1]." ".$value['title']."</h4></a>
							</div>
						</div>";
				}
			}
			$i++;
			
		}
		echo $message;
	}
	
	private function event_show($par,$now_y,$now_m,$max_day){  
        echo "<div class='calendar' data-toggle='calendar'>";
        
		$num = 0;
        $cd = 1;
        
		for($i = 0; $i < 7; $i++){
        
			$fdom = date('w', mktime(0, 0, 0, $now_m, $cd, $now_y));
			$fdom = $fdom - 1;
			
			if($fdom == -1){
					$fdom = 6;
			}
			
			if($fdom == $i){
				$month[$num][$i] = $cd;
				$cd++;
			} else {
				$month[$num][$i] = "";
					}
			}
			
			while(true){
			   $num++;
				 for($i = 0; $i < 7; $i++)
					{
					$month[$num][$i] = $cd;
					$cd++;
					if($cd > $max_day) break;
					}
				if($cd > $max_day) break;
			} 
       
			foreach ($month as $week => $day){
				echo "<div class='row'>";
				foreach ($day as $key => $last){
					echo "<div class='col-xs-12 calendar-day'".$this->offwork($key);
					if ($last != NULL) {
						echo "<time datetime='$last'><a href='calendar.php?mode=fullday&month=".$_GET['month']."&year=".$_GET['year']."&day=$last' class='btn btn-warning btn-xs'><b>$last</b></a></time>";
							if(@$_GET['status'] == NULL) {
								$sta = 'unclose';
							}	else	{
								$sta = $_GET['status'];
							}
						$this->event_this_day ( $now_y, $now_m, $last, $sta);
					}
					echo "</div>";
				}
				echo "</div>";
			} 
	echo "</div>";
    }
	
	public function parse_event(){
        
		$now_y =   mysql_escape_string ( $_GET['year'] ) ;
        $now_m =   mysql_escape_string ( $_GET['month'] ) ;
		
		if (strlen($now_m) == 1) $now_m = "0" . $now_m;	
        
		$max_day_month	= date('t', strtotime($now_y.'-'.$now_m));
		
        $r[0] = $now_y. "-" .$now_m. "-01";
		$r[1] = mysql_escape_string ( $_GET['year'] ). "-" .$now_m. "-" .$max_day_month;
        
		$temp =  SqlRow("?s* `ticket` ?w `st_dtime` ?b  '".$r[0]." #z' _a '".$r[1]." #z' _a `status` != '5'  ?o `st_dtime` ?D");
	    
		$this->event_show($temp,$now_y,$now_m,$max_day_month);
	}
		
	public function on_this_day(){
        
		$now_y =   mysql_escape_string ( $_GET['year'] ) ;
        $now_m =   mysql_escape_string ( $_GET['month'] ) ;
        $now_d =   mysql_escape_string ( $_GET['day'] ) ;
		
		if (strlen($now_m) == 1) $now_m = "0" . $now_m;	
		if (strlen($now_d) == 1) $now_d = "0" . $now_d;	
                
		$temp =  SqlRow("?s* `ticket` ?w `st_dtime` ?l '$now_y-$now_m-$now_d%' _a `status` != '5'  ?o `st_dtime` ?D");
	    echo "<table class='table wrapped'><tr><th>ID</th><th>Автор</th><th>Создана</th><th>Заголовок</th><th>Назначена на</th><th>Категория</th><th>Исполнитель</th><th>Приоритет</th></tr>";
		foreach ($temp as $key => $value){
			echo "<tr><td><b><a href='ticket.php?mode=full&id=".$value['id']."'>".$value['id']."</a></b></td><td>".db_get_caption('users',$value['user_id'])."</td><td>".$value['st_dtime']."</td><td>".$value['title']."</td>
			 <td><b>".$value['st_dtime']."</b></td><td>".db_get_caption('category',$value['category'])."</td><td>".db_get_caption('users',$value['performer'])."</td><td>".db_get_caption('priority',$value['priority'])."</td></tr>";
			}
	}  
	
	public function clegend(){
		$users = array_filter(SqlRow("?s `id`,`caption`,`ucolor` ?f `users`"));
		
		foreach ($users as $key => $value){
			echo "<tr><td>".$value['caption']."</td><td>".WCall::ucol($value['ucolor'])."</td></tr>";
		}
	}
 }
 
 $Call = new WCall();
  
?>

