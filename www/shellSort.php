<?php
function shellSort(array $arr): array {
    $n = count($arr);
    $gap = floor($n / 2);

    while ($gap > 0) {
        for ($i = $gap; $i < $n; $i++) {
            $temp = $arr[$i];
            $j = $i;
            while ($j >= $gap && $arr[$j - $gap] > $temp) {
                $arr[$j] = $arr[$j - $gap];
                $j -= $gap;
            }
            $arr[$j] = $temp;
        }
        $gap = floor($gap / 2);
    }
    return $arr;
}

$input_arr = $_GET['arr'] ?? '1,2';
$string_arr = explode(',', $input_arr);
$int_arr = [];

for ($i = 0; $i < count($string_arr); $i++) {
    $int_arr[$i] = intval($string_arr[$i]);
}

$sortedArray = shellSort($int_arr);

echo htmlspecialchars(string: implode(', ', $sortedArray));
