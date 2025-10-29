<?php

namespace Vendor\Boot;
use Vendor\Secure\Auth as Auth;

session_start();

class App {

    private $callable = array();
    private static $url;

    public static $CurrentActiveUnit;

    public function __construct() {
        $_url = $_SERVER['REQUEST_URI'];

        if ($_url == '/') {
            self::JumpToUrl('/index');
        } elseif (!empty($_url)) {
            self::$url = trim($_url, '/');
        }

        $this->initApp();
    }

    private function initApp() {
        
		/* Auth::CheckAuth( self::$url ); */
		
		$_url = explode('/', self::$url);

        self::$CurrentActiveUnit = array (
			"clas"	=>	$_url[0],
			"path"	=>	MOD . $_url[0] . DS,
			"file"	=>	MOD . $_url[0] . DS . $_url[0] . ".php",
			"html"	=>	MOD . $_url[0] . DS . "html" . DS . "$_url[0].html" ); 
        
        
        array_shift( $_url );

        $meth = array_shift( $_url );
        
        if ( $meth == null )
        {
             $meth = "main";
        }
        
        if (is_array ($_url) ) 
        {  
            $arg = ArrHelp::arrayFlipWithVal( $_url );
        }
        
        
        if (( isset ( self::$CurrentActiveUnit["file"])) && file_exists(self::$CurrentActiveUnit["file"])) {
            require_once ( self::$CurrentActiveUnit["file"] );
            
            $html = ObbHelp::readHtml( self::$CurrentActiveUnit["html"] );
            $this->callable["sitemap"] = $this->initSitemap();
            $this->callable["obj"] = new  self::$CurrentActiveUnit["clas"] ();
			
            if ( method_exists( $this->callable["obj"] , $meth ))
            {             
                $this->callable["callmeth"] = $meth;
                $this->callable = array_merge ( $this->callable , $this->callable["obj"]->$meth ($arg));
                $this->callable = array_merge ( $this->callable , $_SESSION );

                echo ObbHelp::combine ( $this->callable ,  $html  ) ;
            }
            
            else
            {
                self::JumpToUrl("/warn/er100");
            }
        }
    }
   

	public function main ()
	{
		echo "\nMain test " . __CLASS__ ;
	}
   
    public static function JumpToUrl($url = null) {
        header("Location: $url");
       exit;
    }
    
    public function initSitemap ()
    {
        $SiteMap = array ();
        
        $units = array_values(array_diff(scandir( MOD ), array('..', '.')));

        if (is_array ($units))
        {
            foreach ( $units as $id => $unit ){
          
            $navFile = MOD . $unit . DS . "nav.php";
            
			if (file_exists($navFile)) {
                    $f = include ($navFile);

					if ( array_key_exists ( ((int) key ($f)) , $SiteMap ))
					{
						@$n = (array_pop ( array_keys ( $SiteMap ))) + 1;
						$SiteMap [$n] = current($f);
					}
					else{
						$SiteMap [((int) key ($f))] = current($f);
					}
                }
            }
			array_multisort(array_keys($SiteMap), SORT_NATURAL, $SiteMap);
        }
        else {
            $SiteMap[0] = "";
        }
		
		return implode ( "", $SiteMap);
    }
}
