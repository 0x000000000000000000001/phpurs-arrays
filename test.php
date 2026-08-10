<?php
$foldrArray = function($f) {
    return function($init) use ($f) {
        return function($xs) use ($f, $init) {
            $acc = $init;
            for ($i = count($xs) - 1; $i >= 0; $i--) {
                $acc = $f($xs[$i])($acc);
            }
            return $acc;
        };
    };
};

$fromFoldableImpl = function($foldr, $xs) {
    $step = function($x) {
        return function($acc) use ($x) {
            $acc[] = $x;
            return $acc;
        };
    };
    $arr = $foldr($step)([])($xs);
    return array_reverse($arr);
};

print_r($fromFoldableImpl($foldrArray, [1, 2, 3]));
