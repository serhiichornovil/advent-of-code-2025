<?php

$handle = fopen("inputs/1_1.txt", "r");

if ($handle) {
    $dial = 50;
    $minDial = 0;
    $maxDial = 99;
    $result = 0;
    var_dump("Start Dial = $dial");
    while (($line = fgets($handle)) !== false) {
        $line = trim($line);
        if ($line === '') {
            continue;
        }

        preg_match('/^([LR])(\d+)/', $line, $matches);
        $direction = $matches[1] ?? null;
        $angle = isset($matches[2]) ? (int) $matches[2] : null;

        if ($direction === 'L') {
            $dial = (($dial - $angle) % 100 + 100) % 100;
        } elseif ($direction === 'R') {
            $dial = ($dial + $angle) % 100;
            $dial %= 100;
        } else {
            continue;
        }
        
        if ($dial === $minDial) {
            $result++;
        }
        var_dump("Line = $matches[0]");
        var_dump("Dial = $dial");
    }

    fclose($handle);

    echo "Result = ".$result;
} else {
    echo "Cannot open the file";
}