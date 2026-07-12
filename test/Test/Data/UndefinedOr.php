<?php

$undefinedImpl = null;

$defined = function($x) {
    return $x;
};

$eqUndefinedOrImpl = function($eq, $a = null, $b = null) use (&$eqUndefinedOrImpl) {
    if (func_num_args() < 3) {
        $__args = func_get_args();
        return function(...$more) use ($__args, &$eqUndefinedOrImpl) {
            return $eqUndefinedOrImpl(...array_merge($__args, $more));
        };
    }
    return ($a === null && $b === null) || $eq($a)($b);
};

$compareUndefinedOrImpl = function($lt, $eq = null, $gt = null, $compare = null, $a = null, $b = null) use (&$compareUndefinedOrImpl) {
    if (func_num_args() < 6) {
        $__args = func_get_args();
        return function(...$more) use ($__args, &$compareUndefinedOrImpl) {
            return $compareUndefinedOrImpl(...array_merge($__args, $more));
        };
    }
    if ($a === null && $b === null) return $eq;
    if ($a === null) return $lt;
    if ($b === null) return $gt;
    return $compare($a)($b);
};

$exports['undefined'] = $undefinedImpl;
$exports['defined'] = $defined;
$exports['eqUndefinedOrImpl'] = $eqUndefinedOrImpl;
$exports['compareUndefinedOrImpl'] = $compareUndefinedOrImpl;
return $exports;
