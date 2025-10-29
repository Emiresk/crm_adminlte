<?php
	namespace Vendor\Snmp;

	class Help
	{

		public static function DelMatch ( $_line )
		{
			return str_replace ( array ( 'STRING: ','Counter32: ','Counter64: ','Hex-STRING: ',
						'INTEGER: ', 'Gauge32: ', 'Gauge64: ', 'Timeticks: ', 'Hex-', 'HUAWEI, Quidway Series,',
						'iso.3.6.1.2.1.17.7.1.2.2.1.2.', 'iso.3.6.1.2.1.17.4.3.1.2.', '"', 'iso.3.6.1.2.1.17.7.1.4.3.1.1.' ), "", $_line );
		}

		public static function DelKeyMatch ( Array $Array ) : array
		{
			$NewArray = null ;

			foreach ( $Array as $ArrayKey => $Value )
			{
				$NewArray[ self::DelMatch ( $ArrayKey) ] = self::DelMatch ( $Value );
			}

			return $NewArray;
		}

		public static function SortingFdbTable ( $FDB , $VLAN )
		{
			$c = null;

			foreach ( $FDB as $oid => $eth )
			{
				if ( !isset ( $c[ $eth ] ))
				{
					$c[ $eth ][0] = $oid;
				}
				else
				{
					array_push ( $c[ $eth ] , $oid ) ;
				}
			}

			unset ( $c[0] );

			$T = null;
			foreach ( $c as $PortId => $ArrayOfMAC )
			{
				if ( count ( $ArrayOfMAC ) == 1 )
				{
					$T[ $PortId ] = self::DexToHexMac ( $ArrayOfMAC , $VLAN  );
				}
				else
				{
					Foreach ( $ArrayOfMAC as $id => $Dec )
					{
						$T[ $PortId ][ $id ] = self::DexToHexMac ( $Dec , true, $VLAN  );
					}
				}
			}

			return $T;
		}

		public static function DexToHexMac ( $ArrayOfMAC ,  $VlanDatabase = null )
		{
			$Result = null ; $T = null ;

			if ( !is_array (  $ArrayOfMAC ) )
			{
				$Exploded = explode ( '.' , $ArrayOfMAC );
			}
			else
			{
				$Exploded = explode ( '.' , $ArrayOfMAC[0] );
			}


			if ( !empty ( $VlanDatabase ) )
			{
				$Result=[ 	"VLID"   =>  $Exploded [ 0 ] ,
										"VLAN"   =>  $VlanDatabase [ $Exploded [ 0 ] ]];
			}
			else {
				$Result=[ 	"VLID"   =>  $Exploded [ 0 ] ,
										"VLAN"   =>  "VLAN" . $Exploded [ 0 ]];
			}

			unset ( $Exploded [0] );
			$Exploded = array_values ( $Exploded );

			Foreach ( $Exploded as $key => $Dec )
			{
				$T[ $key ] = dechex ( $Dec );
				if ( strlen ( $T [ $key ] ) == 1 ) {
					$T[ $key ] = "0" . dechex ( $Dec );
				}
			}

			$Result [ "MAC" ] = join ( ":" ,  $T );

			return $Result;
		}

}
