<?php
	namespace Vendor\Snmp;

	Snmp_Set_Quick_Print( TRUE );

	class Core
	{

		protected static $_timeout = 1000000;
		protected static $_retry = 3;
		public static $_lastResult = null;


		public static function GetRealWalk ( $host, $comm, $vers, $oid )
		{
			switch( $vers ) {
				case 1:
					return  self::$_lastResult = @snmprealwalk(  $host, $comm, $oid, self::$_timeout, self::$_retry );
					break;

				case '2c':
					return  self::$_lastResult =  Help::DelMatch ( @snmp2_real_walk( $host, $comm, $oid, self::$_timeout, self::$_retry  ));
					break;

				/*
				case '3':
					return self::$_lastResult = @snmp3_real_walk( $this->getHost(), $this->getSecName(), $this->getSecLevel(),
							$this->getAuthProtocol(), $this->getAuthPassphrase(), $this->getPrivProtocol(), $this->getPrivPassphrase(),
							$oid, $this->getTimeout(), $this->getRetry()
						);
					break;
				*/
				default:
					self::$_lastResult =  'Invalid SNMP version: ' . $vers ;
			}
		}

		public static function GetData ( $host, $comm, $vers, $oid  )
		{

			switch( $vers ) {
				case 1:
					  self::$_lastResult = @snmpget(  $host, $comm, $oid, self::$_timeout, self::$_retry );
					break;

				case '2c':
					  self::$_lastResult =  Help::DelMatch ( @snmp2_get( $host, $comm, $oid, self::$_timeout, self::$_retry  ));
					break;

				/*
				case '3':
					return self::$_lastResult = @snmp3_real_walk( $this->getHost(), $this->getSecName(), $this->getSecLevel(),
							$this->getAuthProtocol(), $this->getAuthPassphrase(), $this->getPrivProtocol(), $this->getPrivPassphrase(),
							$oid, $this->getTimeout(), $this->getRetry()
						);
					break;
				*/
				default:
					self::$_lastResult =  False ;
			}

			if( self::$_lastResult === False )
			{
				return   'Invalid SNMP version: ' . $vers ;
			}

			return self::$_lastResult;
		}

		public static function SetData ( $host, $comm, $vers, $oid , $type, $value)
		{
			switch( $vers ) {
				case 1:
					self::$_lastResult = @snmpset( $host, $comm, $oid, $type, $value, self::$_timeout, self::$_retry );
					break;
				case '2c':
					self::$_lastResult = Help::DelMatch ( @snmp2_set( $host, $comm, $oid, $type, $value, self::$_timeout, self::$_retry ) );
					break;
				/*
				case '3':
					self::$_lastResult = @snmp3_set( $this->getHost(), $this->getSecName(), $this->getSecLevel(),
							$this->getAuthProtocol(), $this->getAuthPassphrase(), $this->getPrivProtocol(), $this->getPrivPassphrase(),
							$oid, $type, $value, $this->getTimeout(), $this->getRetry()
						);
					break;
				*/

				default:
					self::$_lastResult =  False ;
			}

			if( self::$_lastResult === False )
			{
				return   'Invalid SNMP version: ' . $vers ;
			}

			return self::$_lastResult ;
		}
	}
