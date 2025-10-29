<?php

namespace Vendor\Secure;
use Vendor\Boot\App as App;

class Auth {
	
	public static function LoginAuth ()
	{
		var_dump ($_POST);
	}
    
	public static function CheckAuth ( $url )
	{
		if ( !isset ( $_SESSION['persona']['uname'] ) && ( $url != 'login' )) App::JumpToUrl('/login');
	}
}
