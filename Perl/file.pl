#!/usr/bin/perl

use Net::Ping;
use Net::SNMP;
use strict;
use warnings;
use diagnostics;
use DBI;
use strict;
use warnings;
use WWW::Telegram::BotAPI;

my $api = WWW::Telegram::BotAPI->new (
        token => '279387180:AAFCFRqWQCagF4TK1zZMbldKMiLBG95xIic'
    );


my $line;
my $time = '3';
my $db = DBI->connect("DBI:mysql:database=itstorm;host=localhost", "root", "realnet_f", {'RaiseError' => 1});
my $comm = 'qwas';
my $snmp_name = '1.3.6.1.2.1.1.4.0';


my $p = Net::Ping->new("icmp");
$p->port_number("7");

while (my $row = <$f>)
{
	chomp $row;
	my ($sname, $sip, $sdesc) = split (';', $row);
	
	if( $p->ping($sip, $time) )
	{
		my $snmp_session = Net::SNMP->session(
                -hostname => $sip,
                -community => $comm,
                -version => 2,);

        my $result = $snmp_session->get_request (
                -varbindlist => [$snmp_name],);

        eval { $db->do ("INSERT INTO `test` VALUES ('NULL', '".$sip."', '".$result->{$snmp_name}."', true)") };
        $snmp_session->close();
	
	}
	else
	{

	eval { $db->do ("INSERT INTO `test` VALUES ('NULL', '".$sip."', '".$sname."', false)") };
	$api->sendMessage ({
                chat_id => 133479400,
                text => "SWITCH $sname (".$sip.") state is down...",});

	}
}

close ($f);
