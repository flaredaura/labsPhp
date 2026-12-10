<?php

$limerick = [
    "There once was a coder named Lee,",
    "Who wrote loops for a living, you see.",
    "When a bug came along,",
    "He sang a small song,",
    "And fixed it in time for tea.",
];

file_put_contents(__DIR__ . "/limerick.txt", implode("\n", $limerick));

$url = "http://jsonplaceholder.typicode.com/comments";

$json = file_get_contents($url);
$data = json_decode($json, true);

var_dump($data);

$dir = __DIR__ . '/data/';
$fileNamePattern = '*.txt';
$files = glob($dir . $fileNamePattern);

file_put_contents(__DIR__ . "/total.txt", implode("\n", $files));

$dir = __DIR__ . '/data/';
$fileNamePattern = '*.txt';
$files = glob($dir . $fileNamePattern);

$outputFile = __DIR__ . '/total.txt';
touch($outputFile);
unlink($outputFile);

$total = 0;

foreach ($files as $file) {
    $lines = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    $firstName = $lines[0];
    $lastName = $lines[1];
    $scoreString = $lines[2];
    $score = intval($scoreString);

    $outputFileHandle = fopen($outputFile, 'a');
    fwrite($outputFileHandle, "Player = $firstName $lastName / Score = $score\n");
    fclose($outputFileHandle);

    $total += $score;
}

$outputFileHandle = fopen($outputFile, 'a');
fwrite($outputFileHandle, "total of all scores = $total");
fclose($outputFileHandle);

print file_get_contents($outputFile);
