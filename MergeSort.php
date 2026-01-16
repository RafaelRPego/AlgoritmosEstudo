<?php

$array = [82, 76, 6, 52, 45, 38, 24, 14, 54, 85, 143, 98, 65, 512, 96, 12, 4, 79];

function mergeSort(array $array) {
    $length = count($array);

    if ($length <= 1) {
        return $array;
      }
      $middle = intdiv($length, 2);
      $left = array_slice($array, 0, $middle);
      $right = array_slice($array, $middle);

      $sortedLeft = mergeSort($left);
      $sortedRight = mergeSort($right);

      return merge($sortedLeft, $sortedRight);

}
function merge(array $right, array $left) {

    $result = [];
    $l = 0; //aqui saos os indexes pae, esquece nao
    $r = 0;

    while ($l < count($left) && $r < count($right)){
        if ($left[$l] < $right[$r]){
            $result[] = $left[$l++];
        } else {
            $result[] = $right[$r++];
        }
    }

    // continua incrementando enquanto o array não tem o tamanho do array
    while ($l < count($left)) {
        $result[] = $left[$l++];
    }

    while ($r < count($right)) {
        $result[] = $right[$r++];
    }

    return $result;

}

echo "Original array: " . implode(', ', $array) . "\n";

$sorted_array = mergeSort($array);
echo "Sorted array: " . implode(', ', $sorted_array) . "\n";