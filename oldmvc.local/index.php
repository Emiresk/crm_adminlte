<?php

error_reporting(E_ALL);

DEFINE('DS', DIRECTORY_SEPARATOR);
DEFINE('DIR', __DIR__ . DS);
DEFINE('MOD', DIR . 'units' . DS);

spl_autoload_register(function ( $e ) {
    $f = strtolower(DIR . str_replace("\\", DS, $e) . ".php");

    if (file_exists($f)) {
        require_once $f;
    }
}
);

$app = new Vendor\Boot\App;















