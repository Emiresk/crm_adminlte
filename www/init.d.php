<?php
/**
 * Created by Emiresk.
 * User: svv
 * Date: 2/25/2016
 * Time: 4:28 PM
 */

require_once 'main.php';

if(isset($_POST["auth"])){
	login($_POST);
}

if(isset($_GET["exit"])){
	unset($_SESSION['login']);
	session_destroy();
	go("login.php");
}

if(isset($_POST["chat_mess"])){
	 chat_add_post($_POST["chat_mess"]);
}

if(isset($_GET["rem"])){
	chat_del_post ($_GET["rem"]);
}


class Rules {
    
    public function __construct(){
           $this->Guard();
    }
    
    public function Guard(){
	   $instanse = array (
            '/index.php'    =>  '1',
			'/ticket.php'	=>	'1',
            '/error.php'	=>	'1',
			'/calendar.php'	=>	'50',
			'/switch.php'	=>	'50',
			'/profile.php'	=>	'100',
            '/main.php'     =>  '100000',
            '/init.d.php'   =>  '100000',
            '/admin.php'    =>  '1000',
            '/map.php'   =>  '50'
            );
            if (isset($_SESSION['login'])){
	           	$access_key = $instanse [$_SERVER['PHP_SELF']]; 
               if($access_key > $_SESSION['access']) go ('error.php?error=500');      
	   }
    }
	

 }
?>