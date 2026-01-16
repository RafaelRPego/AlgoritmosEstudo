<?php

$array =  [4, 6, 12, 14, 24, 38, 45, 52, 54, 65, 76, 79, 82, 85, 96, 98, 143, 512];

function search(array $array, int $x){

    $last = array_key_last($array);
    $start = 0;

    while ($start <= $last) {
        $mid = intdiv(($last + $start), 2);

        if ($array[$mid] === $x){
            return true;
        }
        
        if ($array[$mid] < $x) {
            $start = $mid + 1;
        }
        if($array[$mid] > $x) {
            $last = $mid - 1;
        }
    }

    return false;
}

$x = 12;

echo search($array, $x)
    ? "Element found!"
    : "Element not found!";

