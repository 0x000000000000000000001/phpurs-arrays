<?php

$foldr1Impl = function($f, $xs = null) use (&$foldr1Impl) {
    if (\func_num_args() < 2) {
        $__args = \func_get_args();
        return function(...$more) use ($__args, &$foldr1Impl) {

            return $foldr1Impl(...\array_merge($__args, $more));
        };
    }
    $acc = $xs[\count($xs) - 1];
    for ($i = \count($xs) - 2; $i >= 0; $i--) {
        $acc = $f($xs[$i])($acc);
    }
    return $acc;
};

$foldl1Impl = function($f, $xs = null) use (&$foldl1Impl) {
    if (\func_num_args() < 2) {
        $__args = \func_get_args();
        return function(...$more) use ($__args, &$foldl1Impl) {

            return $foldl1Impl(...\array_merge($__args, $more));
        };
    }
    $acc = $xs[0];
    $len = \count($xs);
    for ($i = 1; $i < $len; $i++) {
        $acc = $f($acc)($xs[$i]);
    }
    return $acc;
};

$traverse1Impl = function($apply, $map = null, $f = null) use (&$traverse1Impl) {
    if (\func_num_args() < 3) {
        $__args = \func_get_args();
        return function(...$more) use ($__args, &$traverse1Impl) {

            return $traverse1Impl(...\array_merge($__args, $more));
        };
    }

    $emptyList = new \stdClass();

    $consList = function($x) {
        return function($xs) use ($x) {
            $obj = new \stdClass();
            $obj->head = $x;
            $obj->tail = $xs;
            return $obj;
        };
    };

    $finalCell = function($head) use ($emptyList) {
        $obj = new \stdClass();
        $obj->head = $head;
        $obj->tail = $emptyList;
        return $obj;
    };

    $listToArray = function($list) use ($emptyList) {
        $arr = [];
        $xs = $list;
        while ($xs !== $emptyList) {
            $arr[] = $xs->head;
            $xs = $xs->tail;
        }
        return $arr;
    };

    $buildFrom = function($x, $ys) use ($apply, $map, $f, $consList) {
        return $apply($map($consList)($f($x)))($ys);
    };

    $go = function($acc, $currentLen, $xs) use (&$go, $buildFrom) {
        if ($currentLen === 0) {
            return $acc;
        } else {
            $last = $xs[$currentLen - 1];
            $cont = new \stdClass();
            $cont->_isCont = true;
            $cont->fn = function() use (&$go, $buildFrom, $last, $acc, $currentLen, $xs) {
                return $go($buildFrom($last, $acc), $currentLen - 1, $xs);
            };
            return $cont;
        }
    };

    return function($array) use ($map, $finalCell, $f, $go, $listToArray) {
        $acc = $map($finalCell)($f($array[\count($array) - 1]));
        $result = $go($acc, \count($array) - 1, $array);
        while (isset($result->_isCont) && $result->_isCont) {
            $fn = $result->fn;
            $result = $fn();
        }
        return $map($listToArray)($result);
    };
};

$exports['foldr1Impl'] = $foldr1Impl;
$exports['foldl1Impl'] = $foldl1Impl;
$exports['traverse1Impl'] = $traverse1Impl;
return $exports;
