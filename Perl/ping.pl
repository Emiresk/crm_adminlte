#!/usr/bin/perl
 use Net::Ping;
 use Net::SNMP;
 use strict;
 use warnings;
 use diagnostics;
 use DBI;

 my $host = "172.20.232.1";
 my $time = 3;
 my $db = DBI->connect("DBI:mysql:database=perl;host=localhost", "root", "realnet_f", {'RaiseError' => 1});
 my $comm = 'qwas';
 my $snmp_name = '1.3.6.1.2.1.1.4.0';

 my $p = Net::Ping->new("icmp");
 $p->port_number("7");

 if( $p->ping($host, $time) )
 {
        my $snmp_session = Net::SNMP->session(
		-hostname => $host,
		-community => $comm,
		-version => 2,
	);
	
	my $result = $snmp_session->get_request (
		-varbindlist => [$snmp_name],
	);
	
	eval { $db->do ("INSERT INTO `test` VALUES ('NULL', '".$host."', '".$result->{$snmp_name}."', true)") };
	$snmp_session->close();
 }
 else
 {
        eval { $db->do ("INSERT INTO `test` VALUES (NULL, '".$host."', '".$host."', false)") };
 }
