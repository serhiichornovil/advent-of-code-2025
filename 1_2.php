<?php

$handle = fopen("inputs/1_1.txt", "r");

if ($handle) {
    $dial = 50;
    $result = 0;

    while (($line = fgets($handle)) !== false) {
        $line = trim($line);
        if ($line === '') {
            continue;
        }

        preg_match('/^([LR])(\d+)/', $line, $matches);
        $direction = $matches[1] ?? null;
        $angle = isset($matches[2]) ? (int) $matches[2] : null;

        if (!$direction || $angle <= 0) {
            continue;
        }

        $start = $dial;
        $passesThroughZero = 0;

        if ($direction === 'R') {
            if ($start === 0) {
                $first = 100;
            } else {
                $first = 100 - $start;
            }

            if ($angle >= $first) {
                $passesThroughZero = 1 + intdiv($angle - $first, 100);
            }

            $dial = ($start + $angle) % 100;

        } elseif ($direction === 'L') {
            if ($start === 0) {
                $first = 100;
            } else {
                $first = $start;
            }

            if ($angle >= $first) {
                $passesThroughZero = 1 + intdiv($angle - $first, 100);
            }

            $dial = (($start - $angle) % 100 + 100) % 100;
        } else {
            continue;
        }

        $result += $passesThroughZero;
    }

    fclose($handle);

    echo "Result = ".$result;
} else {
    echo "Cannot open the file";
}