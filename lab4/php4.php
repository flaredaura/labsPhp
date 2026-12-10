<?php
$name = "Kez";
if (strlen($name) < 4) print "That is a short name\n";

$laundryWeightKg = 10;
if($laundryWeightKg <= 9) print "Fits in standard machine\n";
else print "Needs medium to large machine\n";

$vehicle = "пере";
switch ($vehicle) {
    default :
    print "You have chosen the road less traveled\n";
    break;
case "bus" :
    print "Beep beep\n";
    break;
case "train" :
    print "Runs on tracks\n";
    break;
case "car" :
    print "Has at least three wheels\n";
    break;
case "helicopter" :
    print "Can fly\n";
    break;
case "biycycle" :
    print "You never forget once you have learned\n";
    break;
}

$userNameCorrect = true;
$passwordCorrect = false;
if($userNameCorrect && $passwordCorrect == true)
    print "You are now logged in";
else print "Invalid credentials, please try again";
