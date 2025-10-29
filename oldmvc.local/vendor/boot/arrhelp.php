<?php

namespace Vendor\Boot;

class ArrHelp {
       
    public static function arrayFlipWithVal ( $array = null )
    {
        $val = [];
        
        if ($array) {
            foreach ($array as $null => $key) {
                $val [$key] = '';
            }
        }
        return $val;
    }
}
    

