<?php	
	

	use Vendor\Database\Sqli as DB;
	use Vendor\Support as Support;


	class node 
	{
		private $db;
		

		public function __construct ()
		{
			$this->db = DB::GetDatabaseDriver();
		}

		public function main ()
		{
			return $this->FullList();
		}
		
		

		public function FullList ()
		{
			$brakName = "Full List";
			$result = Support\NodeSupport::UnpackFulllistNodes ($this->db->get( "SELECT * FROM `ssp_node`" ));
			$title = $this->db->get (
				"SELECT COUNT(hostname) as ndall , (SELECT COUNT(`currentstate`) FROM ssp_node WHERE `currentstate` = 1) as ndonline FROM ssp_node"
			);		
			
			
			$title = sprintf ("Всего нод : %s , <span class='text-green'>В сети: %s </span>,  <span class='text-red'>Недоступно: %s</span>" , $title['ndall'], $title['ndonline'], $title['ndall'] - $title['ndonline'] );
			

			return [
				
				'title'		=>	$title,
				'index'		=>	'Список Оборудования',
				'context'	=>	$result,
				
				'breakname' =>	$brakName  
			];
		}

		public function NodeMap ()
		{
			$brakName = "Node Geo Map";
			$include  = '<script src="https://cdn.rawgit.com/openlayers/openlayers.github.io/master/en/v5.3.0/build/ol.js"></script>';

			$result = Support\NodeMapSupport::GetMap(); 

			return [
				'index'		=>	"Карта Оборудования",
				'context'	=> 	$result,
				'breakname' => 	$brakName  ,
				'include'	=>  $include
			];
		}

		public function Manage ()
		{
			$brakName = "Node Manage";
			
			return [
				'index'	=>	'Управление оборудованием',
				'context'=> $_SERVER,
				'breakname' => $brakName  
			];
		}

		public function Services ()
		{
			$brakName = "Node Services";
			
			return [
				'index'	=>	'Сервисы',
				'context'=> $_SERVER,
				'breakname' => $brakName  
			];
		}
		
		public function Show ( $hostname )
		{
			$hostname = key ( $hostname );
			$brakName = $hostname;
			
			$result = Support\NodeSupport::UnpackShowNodes (  $hostname );
			
			return [
				"index"		=>	"Просмотр ноды/хоста <span class='text-green'> $hostname </span> ",
				"context"	=> 	$result,
				"breakname" => 	$brakName  
			];
		}
	}
	
