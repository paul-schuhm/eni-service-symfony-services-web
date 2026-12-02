<?php

require_once 'abspath.php'; //chargé une fois
require_once ABS_PATH . '/src/functions.php';


// var_dump(__DIR__);
// var_dump(__FILE__);
// var_dump(__LINE__);
// die;



$msg = create_message("Jane");
echo $msg . PHP_EOL;


function f($a, $b, $c = null, $d = null, $e = null){

}

//a, b et et
f(1, 1, null, null, 1);
f(1, 1, e: 1);