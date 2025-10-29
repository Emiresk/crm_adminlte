<?php
	namespace Stack\Supporter\Snmp\Vendor\dlink;
	use Stack\Supporter\Snmp\SnmpCore as Snmp;
	use Stack\Supporter\Snmp\SnmpInitLib as Lib;
	
	
	class E3028
	{	
		#Base IOD
		
		private $_system = 'D-Link DES 3028';
		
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
		
		public $_state_factor = array (
				1	=>	'Online',
				2	=>	'Admin Block',
				7	=>	'Offline'
			);
			
		public $_tgm_factor = array 
		(
			1	=>	'E29C85',
			2	=>	'E29AAB',
			7	=>	'E29AA0'
		);
		
		public $_color_factor = array (
				'Online'		=>	'<button class="ui green button" data-tooltip="%s" data-inverted="">%s</button>',
				'Admin Block'	=>	'<button class="ui red button" data-tooltip="%s" data-inverted="">%s</button>',
				'Offline'		=>	'<button class="ui gray button" data-tooltip="%s" data-inverted="">%s</button>'
			);
		
		#FDB Map
		
		public $_vlan_database = '1.3.6.1.2.1.17.7.1.4.3.1.1';
		public $_fdb_database  = '1.3.6.1.2.1.17.7.1.2.2.1.2';
		
		public $_result = array();
		public $_res;
		
		private $ip, $pass, $ver;
		
		public function __construct ( $ip, $pass, $ver )
		{
			$this->ip = $ip; $this->pass = $pass; $this->ver = $ver;
			
			$this->_result['uptime'] = Snmp::get ( $this->ip, $this->pass, $this->ver , $this->_uptime );
			$this->_result['s_class']= $this->_system;
			
			return $this->_result;
		}
		
		public function _getPortState ( $port = null , $max = false )
		{
			if ( (int) $port )
			{
				$this->_result [ 'eth' ] [ $port ] = array (
					'admin'	=>	Snmp::get ( $this->ip, $this->pass, $this->ver , sprintf (  $this->_port_adm_state , $port )),
					'state'	=>	Snmp::get ( $this->ip, $this->pass, $this->ver , sprintf (  $this->_port_cur_state , $port )),
					'descr'	=>	Snmp::get ( $this->ip, $this->pass, $this->ver , sprintf (  $this->_port_descript , $port )),
					
					'tratx'	=>	Snmp::get ( $this->ip, $this->pass, $this->ver , sprintf (  $this->_port_traf_tx , $port )),
					'trarx'	=>	Snmp::get ( $this->ip, $this->pass, $this->ver , sprintf (  $this->_port_traf_rx , $port )),
					
					'errtx'	=>	Snmp::get ( $this->ip, $this->pass, $this->ver , sprintf (  $this->_port_error_tx , $port )),
					'errrx'	=>	Snmp::get ( $this->ip, $this->pass, $this->ver , sprintf (  $this->_port_error_rx , $port )),
					
					'speed'	=>	Snmp::get ( $this->ip, $this->pass, $this->ver , sprintf (  $this->_port_speed , $port )) / $this->_port_speed_limit . " MBit/sec"
				);
				
				$this->_result = $this->_state_factor ( $this->_result );
				$this->_result['if_ports'] = $this->_create_html_eth_forms ( $this->_result['eth'] );
				
				return $this->_result;
			}
			
			elseif ( $port == 'all' )
			{				
				if ( $max ) 
				{ 
					$max = $this->_port_1000_e;
				}
				else
				{
					$max = $this->_port_100_e;
				}
								
				for ( $i = $this->_port_100_f; $i <= $max; $i++ )
				{
					$this->_result [ 'eth' ] [ $i ] = array (
						'admin'	=>	Snmp::get ( $this->ip, $this->pass, $this->ver , sprintf (  $this->_port_adm_state , $i )),
						'state'	=>	Snmp::get ( $this->ip, $this->pass, $this->ver , sprintf (  $this->_port_cur_state , $i )),
						'descr'	=>	Snmp::get ( $this->ip, $this->pass, $this->ver , sprintf (  $this->_port_descript , $i )),
						
						'tratx'	=>	Snmp::get ( $this->ip, $this->pass, $this->ver , sprintf (  $this->_port_traf_tx , $i )),
					    'trarx'	=>	Snmp::get ( $this->ip, $this->pass, $this->ver , sprintf (  $this->_port_traf_rx , $i )),
					
					    'errtx'	=>	Snmp::get ( $this->ip, $this->pass, $this->ver , sprintf (  $this->_port_error_tx , $i )),
					    'errrx'	=>	Snmp::get ( $this->ip, $this->pass, $this->ver , sprintf (  $this->_port_error_rx , $i )),
						
						'speed'	=>	Snmp::get ( $this->ip, $this->pass, $this->ver , sprintf (  $this->_port_speed , $i )) / $this->_port_speed_limit . " MBit/sec"
					);
				}
				
				$this->_result = $this->_state_factor ( $this->_result );
				$this->_result['if_ports'] = $this->_create_html_eth_forms ( $this->_result['eth'] );
				
				return $this->_result;
			}
			
			else
			{				
				for ( $i = $this->_port_100_f; $i <= $this->_port_100_e; $i++ )
				{
					$this->_result [ 'eth' ] [ $i ] = array (
						'admin'	=>	Snmp::get ( $this->ip, $this->pass, $this->ver , sprintf (  $this->_port_adm_state , $i )),
						'state'	=>	Snmp::get ( $this->ip, $this->pass, $this->ver , sprintf (  $this->_port_cur_state , $i )),
						'descr'	=>	Snmp::get ( $this->ip, $this->pass, $this->ver , sprintf (  $this->_port_descript , $i )),
						
						'tratx'	=>	Snmp::get ( $this->ip, $this->pass, $this->ver , sprintf (  $this->_port_traf_tx , $i )),
					    'trarx'	=>	Snmp::get ( $this->ip, $this->pass, $this->ver , sprintf (  $this->_port_traf_rx , $i )),
					
					    'errtx'	=>	Snmp::get ( $this->ip, $this->pass, $this->ver , sprintf (  $this->_port_error_tx , $i )),
					    'errrx'	=>	Snmp::get ( $this->ip, $this->pass, $this->ver , sprintf (  $this->_port_error_rx , $i )),
						
						'speed'	=>	Snmp::get ( $this->ip, $this->pass, $this->ver , sprintf (  $this->_port_speed , $i )) / $this->_port_speed_limit . " MBit/sec"
					);
				}
			
				$this->_result = $this->_state_factor ( $this->_result );
				$this->_result['column'] =  $this->c_count[ count ( $this->_result['eth']  ) / 6  ];
				$this->_result['if_ports'] = $this->_create_html_eth_forms ( $this->_result['eth'] );
				$this->_result['if_ports_detail'] = $this->_create_html_eth_details ( $this->_result['eth'] );
				
				return $this->_result;
			}
			
		}
		
		public function _getBaseInfo ()
		{
			$_BaseInfo = array (
				's_uptime'	=>	Lib::_normalizeUptime ( Snmp::get ( $this->ip, $this->pass, $this->ver , $this->_uptime ) ),
				's_name'	=>	Snmp::get ( $this->ip, $this->pass, $this->ver , $this->_name ),
				's_cpuutil'	=>	"Не поддерживается",
				's_mac'		=>	Lib::_normalizeMac ( Snmp::get ( $this->ip, $this->pass, $this->ver , $this->_mac ) ),
				's_loader'	=>	Snmp::get ( $this->ip, $this->pass, $this->ver , $this->_loader ),
				's_serial'	=>	Snmp::get ( $this->ip, $this->pass, $this->ver , $this->_serial ),
				's_bootrom'	=>	Snmp::get ( $this->ip, $this->pass, $this->ver , $this->_bootrm ),
				's_firmware'=>	Snmp::get ( $this->ip, $this->pass, $this->ver , $this->_firmware )
			);
			
			
			return $_BaseInfo;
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
		
		public function _create_html_eth_forms ( $data )
		{
			
			
			$_html = '<div class="column"><div class="fluid mini ui buttons">%s</div></div>';
			$z  = null;
			$z2  = null;
			$_result = '';
			$num = 1;
			
			foreach ( $data as $ports => $values )
			{
				$tooltip = "Num: {$ports} | State: {$values['state']} | Speed: {$values['speed']} | Descr: {$values['descr']}";
				$z2 = $this->_color_factor [ $values['state'] ] ;
				$z .= sprintf ( $z2, $tooltip, $ports );
				
				if (($num % 6) == 0)
				 {
					$_result .= sprintf ( $_html , $z ) ;
					$z = '';
				 }
				
				$num++;
			}
			
			return $_result;
		}
		
		public function _create_json_eth_forms ( $data )
		{
			
		}		
		
		public function _getPortStateTel ( $rights )
		{
			
			if ( $rights['privl'] >= 3 ) 
				{
					$this->_res = "Результат SNMP запроса состояния портов хоста {$this->ip}\n\n\n";
					
					for ( $i = $this->_port_100_f; $i <= $this->_port_100_e; $i++ )
					{			
						$state = $this->_tgm_factor [ Snmp::get ( $this->ip, $this->pass, $this->ver , sprintf (  $this->_port_cur_state , $i )) ];
						
						$state = hex2bin ( $state );
						
						$this->_res .=  "P: {$i} |  " . $state .
						" | Descr: " . Snmp::get ( $this->ip, $this->pass, $this->ver , sprintf (  $this->_port_descript , $i )) .
						" | TX/RX: " . Snmp::get ( $this->ip, $this->pass, $this->ver , sprintf (  $this->_port_traf_tx , $i )). "/" .
						Snmp::get ( $this->ip, $this->pass, $this->ver , sprintf (  $this->_port_traf_rx , $i )) . "\n";
					}
				}
			else
				{
					$this->_res = "Вы не обладаете правами доступа к данной функции. Ваш уровень доступа : {$rights['privl']}";
				}
			
			return $this->_res;
		}
		
		public function _create_html_eth_details ( $data )
		{
			$_mask = "<tr><td>%s</td><td>%s</td><td>%s</td><td>%s</td><td %s>%s</td><td %s>%s</td></tr>";
			$_line = '';
			
			
			
			foreach ( $data as $_port_id => $_port_data )
			{
				if (( $_port_data['errtx'] > 0 ) || ( $_port_data['errrx'] > 0 ))
				{
					$class = 'class="negative"';
				}
				
				else
				{
					$class = '';
				}
				
				
				
				$_line .= sprintf ( $_mask, $_port_id, $_port_data['descr'], $_port_data['tratx'], $_port_data['trarx'], $class,  $_port_data['errtx'], $class,  $_port_data['errrx'] );
			}
			
			return $_line;
		}
		
		public function _create_json_eth_details ( $data )
		{
			
		}
	}