<?php	
	
	class index
	{
		public $class_name = "Стартовая страница";
		
		public function main ()
		{
			return $this->dashboard();
		}

		public function dashboard ()
		{
			$brakName = "Dashboard";
			
			return [
				'index'	=>	'Контрольная Панель',
				'context'=> var_export ($_SERVER, true),
				'breakname' => $brakName  
			];
		}
	}
	
