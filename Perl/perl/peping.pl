#!/usr/bin/perl
#Require libtime-piece-perl

use strict;
use utf8;
use warnings;
use diagnostics;
use DBI;
use WWW::Telegram::BotAPI;
use Time::Piece;
use Time::Seconds;

binmode ( STDOUT, ':utf8' );

my $Release = 1;
my $Result;
my $EventTime;
my $TotalIdleTime;
my $IdleTime;

my ( $hostname, $ipaddr, $alias, $curstate );
my ( $id, $donwtime, );

my $GetAllNode = "SELECT `hostname`,`ipaddr`,`alias`,`currentstate` FROM `ssp_node` ORDER BY `hostname`";

    my $TeleAPI = WWW::Telegram::BotAPI->new ( token => '739407716:AAEj-juu67go20JSvA_sHujyymxYBr88Y6Y' );
    my $dbh = DBI->connect( "DBI:mysql:database=new_db;host=localhost", "root", "saqw21", {'RaiseError' => 1, mysql_enable_utf8 => 1} );

    my $sth = $dbh->prepare( $GetAllNode );
    $sth->execute() or die "execution failed : $dbh->errstr()";

    while (( $hostname, $ipaddr, $alias, $curstate ) = $sth->fetchrow())
    {
        $EventTime = time;

        if ( system ( "ping -c 5 $ipaddr > /dev/null 2>/dev/null" ) == 0 )
        {
            if ( $curstate == 0 )
            {
                my $sth2 = $dbh->prepare ("SELECT `id`, `downtime` FROM `ssp_node_faillog` WHERE `hostname` = '$hostname' && `idletime` IS NULL ORDER BY `downtime` LIMIT 1");
                $sth2->execute or die "execution failed : $dbh->errstr()";

                    while (( $id, $donwtime, ) = $sth2->fetchrow())
                    {
                        $TotalIdleTime = $EventTime - $donwtime;

                        my $val = Time::Seconds->new ( $TotalIdleTime );
                        $IdleTime = $val->pretty;

                        eval { $dbh->do ("UPDATE `ssp_node_faillog` SET `uptime` = '$EventTime', `idletime` = '$TotalIdleTime', `idlestring` = '$IdleTime' WHERE `id` = '$id'") };
                    }
                
                    eval { $dbh->do ("UPDATE `ssp_node` SET `currentstate` = '1', `downtime` = 'null'  WHERE `ipaddr` = '$ipaddr'") };
                $sth2->finish();

                if ( $Release == 1 )
                {
                    $TeleAPI->sendMessage ({
                        chat_id => -1001360572764,
                        text => "+++ Оповещение +++ \n Свитч: $hostname \n IP: $ipaddr \n Состояние: В сети \n Точка: $alias \n Время простоя: $IdleTime"
                    });
                }

                else
                {
                    print ( "+++ Оповещение +++ \n Свитч: $hostname \n IP: $ipaddr \n Состояние: В сети \n Точка: $alias \n Время простоя: $IdleTime");
                }
            }
        }
        else
        {
            if ( $curstate == 1 )  
            {
                eval { $dbh->do ("UPDATE `ssp_node` SET `currentstate` = '0', `downtime` = '$EventTime'  WHERE `ipaddr` = '$ipaddr'") };
                eval { $dbh->do ("INSERT INTO `ssp_node_faillog` (`id`, `hostname`, `ipaddr`, `downtime` ) VALUES (NULL, '$hostname', '$ipaddr', '$EventTime');") };
    
                if ( $Release == 1 )
                {
                    $TeleAPI->sendMessage ({
                        chat_id => -1001360572764,
                        text => "!!! ВНИМАНИЕ !!! \n Свитч: $hostname \n IP: $ipaddr \n Состояние: НЕ ПИНГАЕТСЯ \n Точка: $alias"
                    });
                }
                else
                {
                    print "!!! ВНИМАНИЕ !!! \n Свитч: $hostname \n IP: $ipaddr \n Состояние: НЕ ПИНГАЕТСЯ \n Точка: $alias";
                }
            }
        }
    }

$sth->finish();
$dbh->disconnect();



