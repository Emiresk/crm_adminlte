<?php

/*
 *	Ajax find ticket
 *	Autor: svv
 *	Date: 4.03.16 
 */

 class Profile 
 {
	
	var $user_data = array ();
	var $notify = array ();
		
	public function get_user()	{

		$user_data = db_fetch_a("SELECT * FROM `users` WHERE `id` = ".mysql_escape_string ($_GET['id']));	
		if($user_data) {
			return $user_data;
		}
		else {
			return 0;
		}
	}
	
	public function notify() {
		$arr = db_fetch_a("SELECT `email`,`icq`,`sms` FROM `users_notify` WHERE `id` = ".mysql_escape_string ($_GET['id']));
			foreach ($arr as $key => $value){
				if($value) $notify[$key] = 'checked'; else  $notify[$key] = '';
			}
		return $notify;
	}
	
	
 }
 
 $Profile = new Profile();
?>

