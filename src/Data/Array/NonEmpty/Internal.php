<?php

$foldr1Impl = function ($f, $xs) {
    $acc = $xs[\count($xs) - 1];
    for ($i = \count($xs) - 2; $i >= 0; $i--) {
        $acc = $f($xs[$i], $acc);
    }
    return $acc;
};

$foldl1Impl = function ($f, $xs) {
    $acc = $xs[0];
    $len = \count($xs);
    for ($i = 1; $i < $len; $i++) {
        $acc = $f($acc, $xs[$i]);
    }
    return $acc;
};

$traverse1Impl = function ($apply, $map, $f) use (&$traverse1Impl) {
    return function ($array) use ($apply, $map, $f, &$traverse1Impl) {
        $emptyList = new \stdClass();

        $consList = function ($x, $xs = null) {
            if (\func_num_args() < 2) {
                return function ($xs) use ($x) {
                    $obj = new \stdClass();
                    $obj->head = $x;
                    $obj->tail = $xs;
                    return $obj;
                };
            }
            $obj = new \stdClass();
            $obj->head = $x;
            $obj->tail = $xs;
            return $obj;
        };

        $finalCell = function ($head) use ($emptyList) {
            $obj = new \stdClass();
            $obj->head = $head;
            $obj->tail = $emptyList;
            return $obj;
        };

        $listToArray = function ($list) use ($emptyList) {
            $arr = [];
            $xs = $list;
            while ($xs !== $emptyList) {
                $arr[] = $xs->head;
                $xs = $xs->tail;
            }
            return $arr;
        };

        $buildFrom = function ($x, $ys) use ($apply, $map, $f, $consList) {
            return $apply($map($consList, $f($x)), $ys);
        };

        $go = function ($acc, $currentLen, $xs) use (&$go, $buildFrom) {
            if ($currentLen === 0) {
                return $acc;
            } else {
                $last = $xs[$currentLen - 1];
                $cont = new \stdClass();
                $cont->_isCont = true;
                $cont->fn = function () use (&$go, $buildFrom, $last, $acc, $currentLen, $xs) {
                    return $go($buildFrom($last, $acc), $currentLen - 1, $xs);
                };
                return $cont;
            }
        };

        $acc = $map($finalCell, $f($array[\count($array) - 1]));
        $result = $go($acc, \count($array) - 1, $array);
        while (isset($result->_isCont) && $result->_isCont) {
            $fn = $result->fn;
            $result = $fn();
        }
        return $map($listToArray, $result);
    };
};

$exports['foldr1Impl'] = $foldr1Impl;
$exports['foldl1Impl'] = $foldl1Impl;
$exports['traverse1Impl'] = $traverse1Impl;
return $exports;
