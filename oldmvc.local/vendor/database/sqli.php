<?php

	namespace Vendor\Database;
	use MySQLi;

	class sqli
	{
		public $state = false;
		public $db;
		
		public function __construct ( $db = 'prim' )
		{	
			$conf =  json_decode ( file_get_contents ( __DIR__ . DS . 'conf.json' ), false );
			
			$this->db  = new mysqli ( 
								$conf->$db->host, 
								$conf->$db->user,
								$conf->$db->pass, 
								$conf->$db->base
							);
			$this->db->set_charset ( $conf->$db->char );

		}
		
		public function get ( $query )
		{
			$line =  $this->db->query ( $query );
			
			if( $line->num_rows > 1 ) 
			{
				while ($ret = $line->fetch_assoc()) {
					$res[] = $ret;
				}
			}
				elseif ( $line->num_rows == 1 ) {
					$res = $line->fetch_assoc();
				}
					
				else {
					$res = null;
				}
			return $res;
		}
	
		public function set ( $query )
		{
			$this->db->query ( $query );
		}


		public function SqliHello()
		{
			return "Sqli Hello!";
		}

		public static function GetDatabaseDriver ()
		{
			return new self();
		}


	}
	