<?php

    namespace Vendor\Support;

    use Vendor\Database\Sqli as DB;
    use Vendor\Boot\{
            ObbHelp as Obb, 
            App as App
    };

    class nodemapsupport {
        public static $DB;

        public static function GetMap ()
        {
            self::$DB = DB::GetDatabaseDriver();
            /*            
            $SqlLine = "SELECT `id` as i,`hostname` as h,`region` as r,`hostparent` as p,`ipaddr` as ip,`alias` as a,`coords` as c,`currentstate` as s,`downtime` as d FROM `ssp_node` ORDER BY `region` ASC";
            $MapData  = self::$DB->get( $SqlLine );

            $map = [
                "MapData"  =>  $MapData
            ];
            */
            $map = [
                "Map"   =>  ""
            ];

            $html = Obb::readHtml ( App::$CurrentActiveUnit["path"] . "html" . DS . "map.html" );

            return Obb::combine ( $map , $html );
        }
    }
