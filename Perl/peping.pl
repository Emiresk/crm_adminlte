#!/usr/bin/perl

use Net::Ping;
use DBI;
use strict;
use warnings;
use WWW::Telegram::BotAPI;
use utf8;

my $api = WWW::Telegram::BotAPI->new (
        token => '279387180:AAFCFRqWQCagF4TK1zZMbldKMiLBG95xIic'
    );

my $line = "SELECT `hostname`,`ipaddress`,`alias`,`snmp_comm`,`state` FROM `ac_node` ORDER BY `hostname` ASC WHERE `ping` != '2'";
my $time = '10';

my $db = DBI->connect("DBI:mysql:database=actros;host=localhost", "realnet", "realnet1", 
	{'RaiseError' => 1, mysql_enable_utf8 => 1});

my $get = $db->prepare($line);  $get->execute();
my $p = Net::Ping->new();

$p->port_number("7");

while (my @row = $get->fetchrow_array())
{
	if( $p->ping($row[1], $time) )
	{
        	
		if ($row[4] != 1)
		{
		eval { $db->do ("UPDATE `ac_node` SET `state` = '1' WHERE `ipaddress` = '$row[1]'") };	
		$api->sendMessage ({
                chat_id => 133479400,
                text => "---------Оповещение---------\nСвитч: $row[2]\nIP: $row[1]\n--------------------------\nСостояние: UP",});
		}
	}
	else
	{
		if($row[4] != 0)
		{
		eval { $db->do ("UPDATE `ac_node` SET `state` = '0' WHERE `ipaddress` = '$row[1]'") };
		$api->sendMessage ({
                chat_id => 133479400,
                text => "******ВНИМАНИЕ******\nСвитч: $row[2]\nIP: $row[1]\n****************\nСостояние: DOWN",});
		}
	}
}


$db->close();
$api->close();
