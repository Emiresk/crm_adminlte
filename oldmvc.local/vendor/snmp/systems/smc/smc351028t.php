<?php


	namespace Vendor\Snmp\Systems\smc;
	
	use Vendor\Snmp\{
		Core as Core,
		Libs as Libs,
		Help as Help
	};



	class SMC351028t
	{
		#Base IOD

		private $_system = 'EdgeCore 3510-28T';

		private $_cpu 	= '1.3.6.1.4.1.171.12.1.1.6.1.0';
		private $_uptime = '1.3.6.1.2.1.1.3.0';
		private $_name = '1.3.6.1.2.1.1.6.0';
		private $_mac = '1.3.6.1.2.1.17.1.1.0';

		private $_loader = '1.3.6.1.4.1.259.10.1.27.1.1.3.1.4.1';
		private $_bootrm = '1.3.6.1.4.1.259.10.1.27.1.1.3.1.5.1';
		private $_firmware = '1.3.6.1.4.1.259.10.1.27.1.1.3.1.6.1';
		private $_serial = '1.3.6.1.4.1.259.10.1.27.1.1.3.1.10.1';

		#Port MAP
		private $_port_100_f = '1';
		private $_port_100_e = '24';
		private $_port_1000_f = '25';
		private $_port_1000_e = '28';


		#Counter Map
		private $_port_cur_state = '1.3.6.1.2.1.2.2.1.8.%s';
		private $_port_adm_state = '1.3.6.1.2.1.2.2.1.7.%s';
		private $_port_speed 	= '1.3.6.1.2.1.2.2.1.5.%s';
		private $_port_speed_limit	= '1000000';
		private $_port_descript  = '1.3.6.1.2.1.31.1.1.1.18.%s';
		private $_port_traf_tx   = '1.3.6.1.2.1.2.2.1.16.%s';
		private $_port_traf_rx   = '1.3.6.1.2.1.2.2.1.10.%s';
		private $_port_error_tx  = '1.3.6.1.2.1.2.2.1.14.%s';
		private $_port_error_rx  = '1.3.6.1.2.1.2.2.1.20.%s';

		private $_run_diag   	 = '1.3.6.1.4.1.259.10.1.27.1.2.3.1.0';
		private $_run_opt	 = 'i';
		private $_diag_status_a  = '1.3.6.1.4.1.259.10.1.27.1.2.3.2.1.2.%s';
		private $_diag_status_b  = '1.3.6.1.4.1.259.10.1.27.1.2.3.2.1.3.%s';
		private $_diag_lengh_a   = '1.3.6.1.4.1.259.10.1.27.1.2.3.2.1.6.%s';
		private $_diag_lengh_b   = '1.3.6.1.4.1.259.10.1.27.1.2.3.2.1.7.%s';

		public $_diag_status = array (
				1	=>	'Не тестировано',
				2	=>	'Все ОК или вкл.кабель с другой стороны',
				3	=>	'Открыта',
				4	=>	'Short (закорочено)',
				7	=>	'Результат не известен',
				8	=>	'Ошибка инпеданса (скрутка, вода, повреждение)',
				9	=>	'Ошибка замера (бывает редко, перезапустите тест)',
				10	=>	'Не поддерживается',
				11	=>	'Порт без кабеля',
				12	=>	'Тестирутеся...'
			);

		public $_state_factor = array (
				1	=>	'Online',
				2	=>	'Admin Block',
				7	=>	'Offline'
			);

		public $_tgm_factor = array
		(
			1	=>	'E29C85',
			2	=>	'E29AA0',
			7	=>	'E29AAB'
		);

		public $_color_factor = array (
				'Online'		=>	'<span class="label label-success">UP</span>',
				'Admin Block'	=>	'<span class="label label-warning">Adm.Off</span>',
				'Offline'		=>	'<span class="label label-default">DOWN</span>'
			);

		public $speed_class = array (
				'0'				=>	'',
				'10MBit/ps'	=>	'bad',
				'100MBit/ps'	=>	'',
				'1000MBit/ps'	=>	''
		);

		#FDB Map

		public $_vlan_database = '1.3.6.1.2.1.17.7.1.4.3.1.1';
		public $_fdb_database  = '1.3.6.1.2.1.17.7.1.2.2.1.2';

		private $_ShowFDBCombo= false;

		public $_result = array();
		public $_res;

		private $ip, $pass, $ver;

		public function __construct ( $ip, $pass, $ver )
		{
			$this->ip = $ip; $this->pass = $pass; $this->ver = $ver;

			$this->_result['uptime'] = Core::GetData ( $this->ip, $this->pass, $this->ver , $this->_uptime );
			$this->_result['s_class']= $this->_system;

			return $this->_result;
		}

		public function GetMacAddressTable ( $port = false , $full = false )
		{
			$fdb  = Help::DelKeyMatch ( Core::GetRealWalk ( $this->ip, $this->pass, $this->ver , $this->_fdb_database  ));
			$vlan = Help::DelKeyMatch ( Core::GetRealWalk ( $this->ip, $this->pass, $this->ver , $this->_vlan_database ));

			$Table =  Help::SortingFdbTable ( $fdb, $vlan );
			ksort ( $Table );
			return $this->CreateHtmlFdbForm ( $Table ) ;

		}

		public function GetIfRealState ( $port = null , $max = false )
		{

				for ( $i = $this->_port_100_f; $i <= $this->_port_100_e; $i++ )
				{
					$this->_result [ 'eth' ] [ $i ] = array (
						'admin'	=>	Core::GetData ( $this->ip, $this->pass, $this->ver , sprintf (  $this->_port_adm_state , $i )),
						'state'	=>	Core::GetData ( $this->ip, $this->pass, $this->ver , sprintf (  $this->_port_cur_state , $i )),
						'descr'	=>	Core::GetData ( $this->ip, $this->pass, $this->ver , sprintf (  $this->_port_descript , $i )),

						'tratx'	=>	Core::GetData ( $this->ip, $this->pass, $this->ver , sprintf (  $this->_port_traf_tx , $i )),
					  'trarx'	=>	Core::GetData ( $this->ip, $this->pass, $this->ver , sprintf (  $this->_port_traf_rx , $i )),

					  'errtx'	=>	Core::GetData ( $this->ip, $this->pass, $this->ver , sprintf (  $this->_port_error_tx , $i )),
					  'errrx'	=>	Core::GetData ( $this->ip, $this->pass, $this->ver , sprintf (  $this->_port_error_rx , $i )),

						'speed'	=>	Core::GetData ( $this->ip, $this->pass, $this->ver , sprintf (  $this->_port_speed , $i )) / $this->_port_speed_limit . "MBit/ps"
					);
				}

				$this->_result = $this->_state_factor ( $this->_result );
				$this->_result = $this->_create_html_eth_details ( $this->_result['eth'] );

				return $this->_result;
		}

		public function GetBasicData ()
		{
			return [
				'uptime'	=>	Libs::SetNormalUpTime ( Core::GetData ( $this->ip, $this->pass, $this->ver , $this->_uptime ) ),
				'name'		=>	$this->_system,
				'cpuutil'	=>	"Не поддерживается",
				'mac'		=>	Libs::SetNormalMac ( Core::GetData ( $this->ip, $this->pass, $this->ver , $this->_mac ) ),
				'loader'	=>	Core::GetData ( $this->ip, $this->pass, $this->ver , $this->_loader ),
				'serial'	=>	Core::GetData ( $this->ip, $this->pass, $this->ver , $this->_serial ),
				'bootrom'	=>	Core::GetData ( $this->ip, $this->pass, $this->ver , $this->_bootrm ),
				'firmware'	=>	Core::GetData ( $this->ip, $this->pass, $this->ver , $this->_firmware )
			];
		}

		public function _state_factor ( $_ifs )
		{
			foreach ( $_ifs['eth'] as $_ifs_id => $_if_state )
			{
				if ( $_if_state['admin'] == 2 )
				{
					$_ifs['eth'][ $_ifs_id ][ 'state' ] = $this->_state_factor['2'];
					$_ifs['eth'][ $_ifs_id ][ 'speed' ] = 0;
				}
				elseif ( $_if_state['state'] != 1 )
				{
					$_ifs['eth'][ $_ifs_id ][ 'state' ] = $this->_state_factor['7'];
					$_ifs['eth'][ $_ifs_id ][ 'speed' ] = 0;
				}
				else
				{
					$_ifs['eth'][ $_ifs_id ][ 'state' ] = $this->_state_factor['1'];
				}

				unset ( $_ifs['eth'][ $_ifs_id ]['admin'] );
			}

			return  $_ifs ;
		}

		public function _create_html_eth_details ( $data )
		{
			$_mask = "
			<tr>
				<td>%s</td>
				<td>%s</td>
				<td>%s</td>
				<td>%s</td>
				<td>%s</td>
				<td class='%s'>%s</td>
			</tr>";
			$_line = '';



			foreach ( $data as $_port_id => $_port_data )
			{
				$_line .= sprintf ( $_mask,

					$_port_id, $_port_data['descr'],
					"{$_port_data['tratx']} /  {$_port_data['trarx']}",
					"{$_port_data['errtx']} /  {$_port_data['errrx']}",
					"{$this->_color_factor[$_port_data['state']]}",
					"{$this->speed_class[$_port_data['speed']]}" ,
					$_port_data['speed'] );

			}
			return $_line;
		}

		public function CreateHtmlFdbForm ( $Schema )
		{
			$_mask = "
			<tr>
				<td>%s</td>
				<td>%s</td>
				<td>%s</td>
				<td>%s</td>
			</tr>";
			$_line = null;


			Foreach ( $Schema as $PortID => $MacAddressTableData )
			{
				if ( count ( $MacAddressTableData ) == 3 )
				{
					$_line .= sprintf ( $_mask ,
						$PortID, $MacAddressTableData["VLID"], $MacAddressTableData["VLAN"], $MacAddressTableData["MAC"]
					);
				}
				else
				{
					if ( !$this->_ShowFDBCombo && ( $PortID > $this->_port_100_e )) continue;
					Foreach ( $MacAddressTableData as $id => $D )
					{
						$_line .= sprintf ( $_mask ,
							$PortID, $D["VLID"], $D["VLAN"], $D["MAC"]
						);
					}

				}
			}

			return $_line;
		}
		/*
		public function _getPortStateTel ( $rights )
		{

			if ( $rights['privl'] >= 3 )
				{
					$this->_res = "Результат SNMP запроса состояния портов хоста {$this->ip}\n\n\n";

					for ( $i = $this->_port_100_f; $i <= $this->_port_100_e; $i++ )
					{
						$state = $this->_tgm_factor [ Core::GetData ( $this->ip, $this->pass, $this->ver , sprintf (  $this->_port_cur_state , $i )) ];

						$state = hex2bin ( $state );

						$this->_res .=  "P: {$i} |  " . $state .
						" | Descr: " . Core::GetData ( $this->ip, $this->pass, $this->ver , sprintf (  $this->_port_descript , $i )) .
						" | TX/RX: " . Core::GetData ( $this->ip, $this->pass, $this->ver , sprintf (  $this->_port_traf_tx , $i )). "/" .
						Core::GetData ( $this->ip, $this->pass, $this->ver , sprintf (  $this->_port_traf_rx , $i )) . "\n";
					}
				}
			else
				{
					$this->_res = "Вы не обладаете правами доступа к данной функции. Ваш уровень доступа : {$rights['privl']}";
				}

			return $this->_res;
		}

		public function _getPortDiag ( $rights, $port  )
		{
			if (( $port == null ) || ( $port < 1 ) ||  ( $port > $this->_port_100_e ))
				{
					$this->_res = "Вы не указали порт, или указали не верный операнд 'port' {$port}";
				}
			else
				{
					$diag = Core::set ( $this->ip, $this->pass, $this->ver , $this->_run_diag, $this->_run_opt, $port );

					sleep (6);

					$pair_status_a	 = Core::GetData ( $this->ip, $this->pass, $this->ver , sprintf ( $this->_diag_status_a , $port ));
					$pair_status_b	 = Core::GetData ( $this->ip, $this->pass, $this->ver , sprintf ( $this->_diag_status_b , $port ));
					$pair_lengh_a	 = Core::GetData ( $this->ip, $this->pass, $this->ver , sprintf ( $this->_diag_lengh_a , $port ));
					$pair_lengh_b	 = Core::GetData ( $this->ip, $this->pass, $this->ver , sprintf ( $this->_diag_lengh_b , $port ));



					$this->_res = "Результат замера порта №{$port} на коммутаторе {$this->ip}\n Статут пары 1-2: " .$this->_diag_status[ $pair_status_a ]  .
					"\n Статут пары 3-6: " .$this->_diag_status[ $pair_status_b ] . "\n Длинна пары 1-2: {$pair_lengh_a} метр(ов)"  . "\n Длинна пары 3-6: {$pair_lengh_b} метр(ов)";

				}

			return $this->_res;
		}
		*/

	}
