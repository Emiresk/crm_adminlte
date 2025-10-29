<?php
	namespace Vendor\Snmp;

	class Inits
	{
		protected $_host;

		protected $_community_read;

		protected $_community_write;

		protected $_version;

		/*
		protected $_secName;

		protected $_secLevel;

		protected $_authProtocol;

		protected $_authPassphrase;

		protected $_privProtocol;

		protected $_privPassphrase;

		protected $_lastResult = null;

		protected $_null = null;
		*/

		public $_switch = array();

		protected $_default = '1.3.6.1.2.1.1.1.0';

		public function __construct ( $SnmpArray )
		{
			$this->setHost ( $SnmpArray )->setCommunity ( $SnmpArray )->setVersion ( $SnmpArray );


			$_call = 'Vendor\Snmp\Systems' . Libs::GetSystemLibrary ( Core::GetData  ( $this->_host, $this->_community_read, $this->_version, $this->_default ) );

			$this->_switch = new $_call ( $this->_host, $this->_community_read, $this->_version );

			if ( $this->_switch == false )
			{
				return "false";
			}

			return $this;
		}

		private function setHost ( $host )
		{
			$this->_host = $host['ipaddr'];
			return $this;
		}

		private function setCommunity ( $comm )
		{
			$this->_community_read = $comm['snmp_read'];
			$this->_community_write = $comm['snmp_write'];
			return $this;
		}

		private function setVersion ( $vers )
		{
			$this->_version = $vers['snmp_rev'];
			return $this;
		}
		/*
		private function setSecLevel ( $host )
		{

		}

		private function setSecName ( $host )
		{

		}

		private function setAuthProto ( $host )
		{

		}

		private function setAuthPass ( $host )
		{

		}

		private function setPrivProto ( $host )
		{

		}

		private function setPrivPass ( $host )
		{

		}
		*/
	}
