<?php
	namespace Vendor\Snmp;

	class Libs
	{

		public static function GetSystemLibrary ( $_identifier )
		{
			$Library = array (

				'DES-1228ME'	=>	'\dlink\E1228',
				'DES-1228ME/ME'	=>	'\dlink\E1228',
				'DES-1210-28'	=>	'\dlink\E121028',
				'DES-1210-52'	=>	'\dlink\E121052',				
				'DES-1210-28/ME'=>	'\dlink\E122828',
				'DES-3028'		=>	'\dlink\E3028',
				'DES-3052'		=>	'\dlink\E3052',
				'DES-3200-10'	=>	'\dlink\E320010',
				'DES-3200-18'	=>	'\dlink\E320018' ,
				'DES-3200-26'	=>	'\dlink\E320026',
				'DES-3526'		 =>	'\dlink\E3526',
				'DGS-1210-24'	 =>	'\dlink\G121024',
				'DGS-1210-52'	 =>	'\dlink\G121052',
				'DGS-1100-06/ME' =>	'\dlink\G110006',
				'DGS-3000-10TC'	 =>	'\dlink\G300010',
				'DGS-3100-24TG'	 =>	'\dlink\G310024',
				'DGS-3120-24SC'	 =>	'\dlink\G312024SC',
				'DGS-3120-48TC'	 =>	'\dlink\G312048TC',
				'DGS-3200-10'	 =>	'\dlink\G320010',
				'S2326TP-EI'	 =>	'\huawei\S2326TPEI',

				'SPS224G4'		 =>	'\cisco\SPS224G4',
				'24-port 10/100' =>	'\cisco\SPS224G4',
				'C2950 Software' =>	'\cisco\WSC295024',

				'Dell 3324' 	=>	'\dell\PC3324',

				'ECS3510-28T'     =>  '\smc\SMC351028t',
				'ECS4510-28F'     =>  '\smc\SMC451028f',
				'8 SFP ports + 4 Gigabit'=>	'\smc\TS8612',
				'Summit200-24'	=>	'\extreme\S20024');

			foreach ( $Library as $ID_KEY => $_namespace )
			{
				if ( stripos ( $_identifier, $ID_KEY ) !== false )
				{
					$namespace = $_namespace;
				}
			}

			if ( empty ( $namespace )) {
				return $_identifier;
			}

			else {
				return  ( $namespace );
			}


		}

		public static function SetNormalUpTime ( $uptime  ){

			if( $uptime )
			{
				$uptime = explode ( ":", $uptime );
				$time = sprintf ("Дни: %s, Часы: %s, Минуты: %s" , $uptime[0], $uptime[1], $uptime[2] );
			}
			else
			{
				$time = "Ошибка запроса.";
			}

			return $time;
		}

		public static function SetNormalMac ( $mac  ){

			if( $mac )
			{
				$mac = trim ( $mac );
				$mac = explode ( " ", $mac );
				$mac = join ( "-", $mac );
			}
			else
			{
				$mac = "Ошибка запроса.";
			}

			return $mac;
		}
	}
