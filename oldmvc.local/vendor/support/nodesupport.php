<?php

namespace Vendor\Support;
use Vendor\Boot\ObbHelp as Obb;
use Vendor\Boot\App as App;
use Vendor\Database\Sqli as DB;
use Vendor\Snmp as Snmp;

class nodesupport
{
    public static $DB;

	public static function UnpackFulllistNodes ( $pack )
    {

		$html = Obb::readHtml ( App::$CurrentActiveUnit["path"] . "html" . DS . "fulllist.html" );

        $line = "";
        $lineMobile = "";

		$tr = '<tr>
					<td>%s</td>	<!-- ID -->
					<td><a href="/node/show/%s">%s</a></td> <!-- LINK -->
					<td>%s</td> <!-- IP -->
					<td>%s</td> <!-- REG -->
					<td>%s</td> <!-- ADR -->
					<td>%s</td> <!-- STATE -->
					<td>%s</td>  <!-- DOWN -->
				</tr>';

		$trMobile = '<tr>
						<td><a href="/node/show/%s">%s</a></td> <!-- LINK -->
						<td>%s</td> <!-- IP -->
						<td>%s</td> <!-- ADR -->
					</tr>';


        foreach ( $pack as $nodeID => $nodeValue )
        {
            $line .= sprintf ($tr ,
				$nodeValue["id"],
				$nodeValue["hostname"], $nodeValue["hostname"],
				$nodeValue["region"],
				$nodeValue["ipaddr"],
				$nodeValue["alias"],
				self::OnBool ( $nodeValue["currentstate"] ),
				self::CalculateDownTime ( $nodeValue["downtime"] )
			);

			$lineMobile .= sprintf ($trMobile ,
				$nodeValue["hostname"], $nodeValue["hostname"],
				$nodeValue["ipaddr"],
				$nodeValue["alias"]
			);

        }

        $line = [ "list" => $line , "listMobile" => $lineMobile ];

        return Obb::combine ( $line , $html ) ;
    }

	public static function UnpackShowNodes ( $hostname )
    {
		self::$DB = DB::GetDatabaseDriver();

		$switch = self::$DB->get( "SELECT * FROM `ssp_node` where `hostname` = '{$hostname}'" );
		$snmpinit = new Snmp\Inits  ( $switch );



		$node = [
					"switch" 			=>  $switch ,
					"snmp" 				=>  $snmpinit->_switch->GetBasicData() ,
					"if_ports_detail"	=> $snmpinit->_switch->GetIfRealState(),
					"fdb_table" 		=>	$snmpinit->_switch->GetMacAddressTable()
				];

		$html = Obb::readHtml ( App::$CurrentActiveUnit["path"] . "html" . DS . "show.html" );

		return Obb::combine ( $node , $html );
    }

	public static function OnBool ( $line )
	{
		$true  = '<p class="text-green">В сети</p>';
		$fals  = '<p class="text-red"><b>Не отвечает</b></p>';

		return ( $line ) ? $true : $fals ;
	}

	public static function CalculateDownTime ( $time )
	{
		if ( $time )
		{
			$result = date ( "<b>H Час(а,ов), i минут</b>" , time() - $time );
			$result = sprintf ( '<p class="text-red">%s</p>' , $result );
		}

		else
		{
			$result = '<p class="text-green">Доступен</p>';
		}

		return $result;
	}


}
