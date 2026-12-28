<?php


$dictionary=array(

'KEYWORD'=>'Keyword',
'CONTENT_SOURCE'=>'Content source',
'QRCODES_USAGE'=>'Usage:',
'QRCODES_CODE_NOT_FOUND_BEFORE'=>'Code',
'QRCODES_CODE_NOT_FOUND_AFTER'=>'not found'

/* end module names */


);

foreach ($dictionary as $k=>$v) {
 if (!defined('LANG_'.$k)) {
  define('LANG_'.$k, $v);
 }
}
