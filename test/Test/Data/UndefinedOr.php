<?php

$undefinedImpl = null;

$defined = function ($x) {
    return $x;
};

$eqUndefinedOrImpl = function ($eq, $a, $b) use (&$eqUndefinedOrImpl) {
    return ($a === null && $b === null) || $eq($a)($b);
};

$compareUndefinedOrImpl = function ($lt, $eq, $gt, $compare, $a, $b) use (
    &$compareUndefinedOrImpl,
) {
    if ($a === null && $b === null) {
        return $eq;
    }
    if ($a === null) {
        return $lt;
    }
    if ($b === null) {
        return $gt;
    }
    return $compare($a)($b);
};

$exports['undefined'] = $undefinedImpl;
$exports['defined'] = $defined;
$exports['eqUndefinedOrImpl'] = $eqUndefinedOrImpl;
$exports['compareUndefinedOrImpl'] = $compareUndefinedOrImpl;
return $exports;
