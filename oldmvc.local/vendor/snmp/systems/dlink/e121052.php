<?php


	namespace Vendor\Snmp\Systems\dlink;
	use Vendor\Snmp\Core as Core;
	use Vendor\Snmp\Libs as Libs;
	use Vendor\Snmp\Help as Help;


	class E121052
	{
		#Base IOD

		private $_system = 'D-Link DES1210-52 WebSmart';

		private $_cpu 	= '';
		private $_uptime = '1.3.6.1.2.1.1.3.0';
		private $_name = '1.3.6.1.2.1.1.6.0';
		private $_mac = '1.3.6.1.2.1.17.1.1.0';

		private $_loader = '1.3.6.1.4.1.259.10.1.27.1.1.3.1.4.1';
		private $_bootrm = '1.3.6.1.4.1.259.10.1.27.1.1.3.1.5.1';
		private $_firmware = '1.3.6.1.4.1.259.10.1.27.1.1.3.1.6.1';
		private $_serial = '1.3.6.1.4.1.259.10.1.27.1.1.3.1.10.1';

		#Port MAP
		private $_port_100_f = '1';
		private $_port_100_e = '48';
		private $_port_1000_f = '49';
		private $_port_1000_e = '52';


		#Counter Map
		private $_port_cur_state = '1.3.6.1.2.1.2.2.1.8.%s';
		private $_port_adm_state = '1.3.6.1.2.1.2.2.1.7.%s';
		private $_port_speed 	= 	 '1.3.6.1.2.1.2.2.1.5.%s';
		private $_port_speed_limit	= '1000000';
		private $_port_descript  = '1.3.6.1.2.1.31.1.1.1.18.%s';
		private $_port_traf_tx   = '1.3.6.1.2.1.2.2.1.16.%s';
		private $_port_traf_rx   = '1.3.6.1.2.1.2.2.1.10.%s';
		private $_port_error_tx  = '1.3.6.1.2.1.2.2.1.14.%s';
		private $_port_error_rx  = '1.3.6.1.2.1.2.2.1.20.%s';

		public $_state_factor = array (
				1	=>	'Online',
				2	=>	'Admin Block',
				7	=>	'Offline'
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

		public $_vlan_database = 'iso.3.6.1.2.1.17.7.1.2.2.1.2.';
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
			$vlan = null;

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
				'uptime'		=>		Libs::SetNormalUpTime ( Core::GetData ( $this->ip, $this->pass, $this->ver , $this->_uptime ) ),
				'name'			=>		$this->_system,
				'cpuutil'		=>		"Не поддерживается",
				'mac'				=>		Libs::SetNormalMac ( Core::GetData ( $this->ip, $this->pass, $this->ver , $this->_mac ) ),
				'loader'		=>		"Не поддерживается",
				'serial'		=>		"Не поддерживается",
				'bootrom'		=>		"Не поддерживается",
				'firmware'	=>		"Не поддерживается"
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


	}
