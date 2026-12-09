<?php
$heights = [
    "Fred"   => "1.82",
    "Joelle" => "1.55",
    "Robin"  => "1.70",
];

foreach ($heights as $key => $value) {
    print $key . " " . $value . "\n";
}
print "\n";

$moviesAndDurationAndActor = [
    "Back to the Future" => [
        "duration"      => 116,
        "actor"  => "Michael J. Fox",
    ],
    "The Fifth Element" => [
        "duration"      => 126,
        "actor"  => "Bruce Willis",
    ],
    "Alien" => [
        "duration"      => 117,
        "actor"  => "Sigourney Weaver",
    ],
];

foreach ($moviesAndDurationAndActor as $key => $arrayValue) {
    print $key . "\n";

    foreach ($arrayValue as $key => $value) {
        print "\t" . $key . "\t" . $value . "\n";
    }
}
print "\n";

$even = [2, 4, 6, 8];
$odd = [1, 3, 5, 7, 9];

$together = [...$odd, ...$even];

sort($together);

foreach ($together as $element) {
    print $element . " ";
}







