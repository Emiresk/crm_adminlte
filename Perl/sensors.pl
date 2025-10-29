#!/usr/bin/perl

use Net::Ping;
use Net::SNMP;
use strict;
use warnings;
use diagnostics;
use DBI;
use WWW::Telegram::BotAPI;
use utf8;

my $sensor = "SELECT  
	`sensors`.`port`, `sensors`.`currstate`,
	`switch`.`hostname`, `switch`.`ipaddress`, `switch`.`alias`, `switch`.`snmp`, `switch`.`id`  
	FROM  `itstorm`.`switch` 
	LEFT OUTER JOIN  `itstorm`.`sensors` ON  `sensors`.`sid` =  `switch`.`id` 
	WHERE `sensors`.`port` != 'NULL'";

my $time = '3';
my $sport = '1.3.6.1.2.1.2.2.1.8.';

my $api = WWW::Telegram::BotAPI->new (token => '279387180:AAFCFRqWQCagF4TK1zZMbldKMiLBG95xIic');

my $db = DBI->connect("DBI:mysql:database=itstorm;host=localhost", "root", "realnet_f", {'RaiseError' => 1, mysql_enable_utf8 => 1});

my $allSensor = $db->prepare ($sensor); $allSensor->execute();

my $p = Net::Ping->new("icmp");	$p->port_number("7");

while (my @sen = $allSensor->fetchrow_array())
{
	if( $p->ping($sen[3], $time) )
	{
		
                my $snmp_session = Net::SNMP->session(
                -hostname => $sen[3],
                -community => $sen[5],
                -version => 2);

	        my $result = $snmp_session->get_request (
                -varbindlist => [$sport.$sen[0]]);

		if($result->{$sport.$sen[0]} != 1)
			{
	 			if($sen[1] != 0)
				{
					eval { $db->do ("UPDATE `sensors` SET `currstate` = '0' WHERE `sid` = '$sen[6]'") };
					 
		        		$api->sendMessage ({
                				chat_id => 133479400,
                				text => "****SENSOR DOWN****\nIP: $sen[3]\nHOST: $sen[2]\nADDR: $sen[4]\n******220v OFF*****"});
				}
			}
		else
			{
				if ($sen[1] == 0)
				{
					eval { $db->do ("UPDATE `sensors` SET `currstate` = '1' WHERE `sid` = '$sen[6]'") };

                                	$api->sendMessage ({
                                        	chat_id => 133479400,
                                        	text => "-----SENSOR UP-----\nIP: $sen[3]\nHOST: $sen[2]\nADDR: $sen[4]\n------220v UP------"});
				}

			}
	}
}

