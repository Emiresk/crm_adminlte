<?php
    define('DS', DIRECTORY_SEPARATOR);
    define('DOC_ROOT', $_SERVER['DOCUMENT_ROOT'].DS);

    global $Line;

    spl_autoload_register(
        function ($className) {
            $__autoLoadClassFile = DOC_ROOT.strtolower(str_replace('\\', DS, $className).'.php');

            if (file_exists($__autoLoadClassFile)) {
                require_once $__autoLoadClassFile;
            }
        }
    );

    class ApiTelegramBot
    {
        private static $BotTokenKey = '739407716:AAEj-juu67go20JSvA_sHujyymxYBr88Y6Y';

        public static function SendMSG($data)
        {
            file_get_contents('https://api.telegram.org/bot'.self::$BotTokenKey.'/sendMessage?'.http_build_query($data));
        }
    }

    $encodeData = json_decode(file_get_contents('php://input'), true);
	
	var_dump ($encodeData);
    
	$__stream = [ 'chat_id' => $encodeData['message']['chat']['id'],
                    'text' => $encodeData['message']['text'], ];
		
    ApiTelegramBot::SendMSG($__stream);
