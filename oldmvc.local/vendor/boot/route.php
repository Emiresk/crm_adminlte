<?php

namespace Proto\Boot;

session_start();

class Route {

    private static $_url;
    private $ext_tmp = array();
    private $endOfStruct = array();
    private $classMethodResult = array();

    public function __construct() {
        $_url = $_SERVER['REQUEST_URI'];

        if ($_url == '/') {
            self::Redirect('/index');
        } elseif (!empty($_url)) {
            self::$_url = trim($_url, '/');
        }

        $this->init();
    }

    private function init() {
        $arr = explode('/', self::$_url);
        $class = array_shift($arr);
        $path = PL . $class . DS;
        $file = $path . $class . '.php';
        $view = $path . 'html' . DS . $class . '.html';

        $method = array_shift($arr);

        if (is_array($arr)) {
            foreach (array_shift($arr) as $param) {
                if (stripos("=", $param) !== true) {
                    $temp = explode("=", $param);
                    @$this->ext_tmp[$temp[0]] = $temp [1];
                }
            }
            $arr = $this->ext_tmp;
        }

        if (isset($file)) {
            if (file_exists($file)) {
                include $file;

                $view = self::ObReadFile($view);
                $class = new $class();

                if ($method == null) {
                    $method = 'main';
                }

                if (method_exists($class, $method)) {
                    $this->classMethodResult = array(
                        'class' => $class->getClassName(),
                        'sub' => ucfirst($method),
                        'body' => $class->$method($arr));
                    // echo "<pre>";
                    // print_r ( $this->classMethodResult);
                    // exit();

                    $this->classMethodResult ['navi'] = $this->createNavigation();

					var_dump ( $this );
					
                    //$this->endOfStruct = array_merge($this->classMethodResult, $_SESSION);
                    //echo self::PreViewProccess($this->endOfStruct, $view);
                }

                // else
                // {
                // self::Redirect ('/fail/func');
                // }
            } else {
                Misc::$value = $_url;
                self::Redirect('/fail/page');
            }
        } else {

            self::Redirect('/fail/page');
        }
    }

    public static function Redirect($uri) {
        header("Location: $uri");
        exit;
    }

    public static function ObReadFile($file) {
        if (file_exists($file)) {
            ob_start();
            include ( $file );
            return ob_get_clean();
        } else {
            return "Error load File $file";
        }
    }

    public static function PreViewProccess($in = null, $out = null) {

        $fblock = "[%s]";
        $dblock = "[%s]::[%s]";

        foreach ($in as $block => $array) {
            if (is_array($array)) {
                foreach ($array as $key => $data) {
                    $find = sprintf($dblock, $block, $key);
                    $out = str_replace($find, $data, $out);
                }
            } else {
                $find = sprintf($fblock, $block, $array);
                $out = str_replace($find, $array, $out);
            }
        }


        $out = preg_replace("/\[.*]::\[.*]/", '', $out);
        return preg_replace("/\[.*]/", '', $out);
    }

    public static function getPlugin() {
        $plugins = array_values(array_diff(scandir($_SERVER["DOCUMENT_ROOT"] . DS . "units" . DS), array('..', '.')));
        return $plugins;
    }

    private function createNavigation($plugins = null) {
        if (!$plugins)
            $plugins = self::getPlugin();

        $nav = null;

        foreach ($plugins as $id => $protoPlug) {
            $navFile = $_SERVER["DOCUMENT_ROOT"] . DS . "plugins" . DS . $protoPlug . DS . 'nav.nav';

            if (file_exists($navFile)) {
                $nav .= self::ObReadFile($navFile);
            }
        }

        return $nav;
    }

}
