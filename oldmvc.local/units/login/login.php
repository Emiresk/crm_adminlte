<?php	
	
	use Vendor\Database\Sqli as Database;
	use Vendor\Boot\App as App;
	
	class login
	{
		private static $DB;
		
		public function __construct ()
		{
			/* self::$DB = Database::GetDatabaseDriver(); */
		}
		
		public function main ()
		{		
			
			
			if ( isset ( $_POST ) && ( !empty ( $_POST["uname"] ) && !empty ( $_POST["hash32"]))) 
			{
				/* $AuthFormQueryResult = @self::$DB->get ( sprintf ("select * from `ssp_persona` where `uname` = '%s'" , $_POST['uname'] )) ;
						
				if ( is_array ( $AuthFormQueryResult )) 
				{ */
					
					
					$rootHash = md5 ( $_POST["hash32"] . md5 ( $_POST["uname"] ));
					

					/* if ( $rootHash === $AuthFormQueryResult["hash32"] )
					{
						unset ( $AuthFormQueryResult["hash32"] ); 
						*/
						
						$_SESSION = [ "persona" => $AuthFormQueryResult ];
						
						/* 		self::$DB->set (
							sprintf  ( "UPDATE `ssp_persona` SET `lastlogin` = '%s' WHERE `id` = '%s'", date("U"), $_SESSION["persona"]["id"] )
						); */
						
						App::JumpToUrl ("/index");
			}
				/* }
				
				else
				{
					return $this->auth( "Не верно указан Логин или Пароль. Попробуйте ввести еще раз." );
				}
			} */
			
			return $this->auth();
		}

		public function auth ( $context  = null )
		{			
			return [ 'context' => $context ];
		}
		
		public function exit ( $context  = null )
		{			
			unset ( $_SESSION );
			session_destroy();
			App::JumpToUrl ("/login");
		}
	}
	
