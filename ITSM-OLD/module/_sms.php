<?php
require_once('sms.class.php');
$sms = new SMSclient('380937622507', 'poiuytr1');
$id = $sms->sendSMS('RealNET','+380958816879', 'Новая заявка');