<?php

namespace Vendor\Boot;

class ObbHelp {
       
    public static function readHtml ( $filePath )
    {
       if (file_exists( $filePath )) {
            ob_start();
            include ( $filePath );
            return ob_get_clean();
        } else {
            return "Error load File $file";
       }
    }
	
	public static function combine( $in = null, &$out = null ) 
	{	
        $fblock = "[%s]";
        $dblock = "[%s]::[%s]";

        foreach ($in as $block => $array) {
            if (is_array($array)) {
                foreach ($array as $key => $data) {
                    $find = sprintf($dblock, $block, $key);
                    $out = str_replace($find, $data, $out);
                }
            } 
			elseif ( is_object ( $array ) )
			{
				continue;
			}
			
			else {
                $find = sprintf($fblock, $block, $array);
                $out = str_replace($find, $array, $out);
            }
        }

        $out = preg_replace("/\[.*]::\[.*]/", '', $out);
        return preg_replace("/\[.*]/", '', $out);
    }
}
    

