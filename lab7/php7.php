<?php

$colors = ["blue", "green", "red", "black", "yellow"];
$key = array_rand($colors);
print $key . "\n" . "\n";
switch ($key) {
    case 0:
        print "blue" . "\n";
        break;
    case 1:
        print "green" . "\n";
        break;
    case 2:
        print "red" . "\n";
        break;
    case 3:
        print "black" . "\n";
        break;
    case 4:
        print "yellow" . "\n";
        break;   
}
print "\n";

foreach ($colors as $color) {
    print $color . "\n";
}
print "\n";

$lastColor = array_pop($colors);
print "last color = $lastColor\n";
var_dump($colors);
print "\n";

$num = [23, 31, 55];
$count = count($num);
$sum = array_sum($num);
print "$count" . "\n" . "$sum";
