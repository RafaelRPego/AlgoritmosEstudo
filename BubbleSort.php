<?php

$array = [82, 76, 6, 52, 45, 38, 24, 14, 54, 85, 143, 98, 65, 512, 96, 12, 4, 79];

$keyLast = array_key_last($array);

function bubbleSort(array $array, int $key_last)
{
    for ($i = 0; $i < $key_last; $i++) {
        for ($j = 0; $j < $key_last - $i; $j++) {
            if ($array[$j] > $array[$j + 1]) {
                $temp = $array[$j];
                $array[$j] = $array[$j + 1];
                $array[$j + 1] = $temp;
            };
        };
    };

    return $array;
};

$resultado = bubbleSort($array, $keyLast);
var_dump(implode(",",$resultado));
