<?php

$name = 'Олександр';
$name .= ' is learning php';
print $name . "\n";

$fruit = 'apple';
print "$fruit juice is made from {$fruit}s\n"; 

$fruit = 'orange';
print "$fruit juice is made from oranges\n";

$smiley1 = "\u{1F60A}";
$smiley1 = "\u{1F60A}";

$happyMessage = <<<EOT

$smiley1
$smiley1

EOT;
print $happyMessage;
print "\n";

$appleJuice = 'apple juice is made from apples.';
print substr($appleJuice, 12);

