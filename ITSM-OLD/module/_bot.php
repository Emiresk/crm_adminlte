<?php

    define('UIN', 673556146);
    define('PASSWORD', 'Realnet_f7');
    $icq = new WebIcqLite();
    if($icq->connect(UIN, PASSWORD)){
        if(!$icq->send_message('7200189', 'Hello from php!!!')){
            echo $icq->error;
        }else{
            echo 'Message sent';
        }
        $icq->disconnect();
    }else{
        echo $icq->error;
    }
?>