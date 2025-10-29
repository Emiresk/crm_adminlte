<?php
	namespace Stack\Supporter\Snmp\Vendor\smc;
	use Stack\Supporter\Snmp as Snmp;
	
	class SMC451028f
	{	
		#Base IOD
		
		public $_cpu 	= '1.3.6.1.4.1.171.12.1.1.6.1.0';
		public $_uptime = '1.3.6.1.2.1.1.3.0';
		
		#Port MAP
		public $_ports_100_f = '1';
		public $_ports_100_e = '24';
		public $_ports_1000_f = '25';
		public $_ports_1000_e = '28';
		
		#Counter Map
		public $_port_cur_state = '1.3.6.1.2.1.2.2.1.8.%s';
		public $_port_adm_state = '1.3.6.1.2.1.2.2.1.7.%s';
		public $_port_speed 	= '1.3.6.1.2.1.2.2.1.5.%s';
		public $_port_descript  = '1.3.6.1.2.1.31.1.1.1.18.%s';
		public $_port_traf_tx   = '1.3.6.1.2.1.2.2.1.16.%s';
		public $_port_traf_rx   = '1.3.6.1.2.1.2.2.1.10.%s';
		public $_port_error_tx  = '1.3.6.1.2.1.2.2.1.14.%s';
		public $_port_error_rx  = '1.3.6.1.2.1.2.2.1.20.%s';
		
		#FDB Map
		
		public $_vlan_database = '1.3.6.1.2.1.17.7.1.4.3.1.1';
		public $_fdb_database  = '1.3.6.1.2.1.17.7.1.2.2.1.2';
		
		
		
		public function __construct ()
		{
			return "Hi! I am D-Link 3028";
		}
		
		
	}