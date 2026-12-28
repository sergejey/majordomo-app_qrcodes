<?php


$dictionary=array(

'KEYWORD'=>'Ключевое слово',
'CONTENT_SOURCE'=>'Источник данных',
'QRCODES_USAGE'=>'Использование:',
'QRCODES_CODE_NOT_FOUND_BEFORE'=>'Код',
'QRCODES_CODE_NOT_FOUND_AFTER'=>'не найден'

/* end module names */


);

foreach ($dictionary as $k=>$v) {
 if (!defined('LANG_'.$k)) {
  define('LANG_'.$k, $v);
 }
}
