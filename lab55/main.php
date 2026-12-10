<?php

$str1 = '123';
print $str1;
require_once 'php5.php';
$str3 = '789' . "\n" . "\n";
print $str3;

require_once __DIR__ . '/function.php';
$res1 = which_is_larger(4.2, 5.5);
print "the larger of 4 and 5 = $res1\n";
$res2 = which_is_larger(21, 19);
print "the larger of 21 and 19 = $res2\n";
$res3 = which_is_larger(3, 3);
print "the larger of 3 and 3 = $res3\n\n";

require_once __DIR__ . '/my_functions.php';
capital_o();
