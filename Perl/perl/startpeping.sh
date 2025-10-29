#!/bin/bash
now="$(date)"
echo "start peping $now..." >> /var/log/peping.log

/usr/bin/perl /srv/cron/peping.sh
