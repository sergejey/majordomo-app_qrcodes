<?php


$dictionary=array(

'KEYWORD'=>'Ключове слово',
'CONTENT_SOURCE'=>'Джерело даних',
'QRCODES_USAGE'=>'Використання:',
'QRCODES_CODE_NOT_FOUND_BEFORE'=>'Код',
'QRCODES_CODE_NOT_FOUND_AFTER'=>'не знайдено'

/* end module names */


);

foreach ($dictionary as $k=>$v) {
 if (!defined('LANG_'.$k)) {
  define('LANG_'.$k, $v);
 }
}
