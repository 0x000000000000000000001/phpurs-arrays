<?php

$new = function() use (&$new) {
    return (object)["value" => []];
};

$peekImpl = function($just, $nothing, $i, $xs) use (&$peekImpl) {
    return ($i >= 0 && $i < \count($xs->value)) ? $just($xs->value[$i]) : $nothing;
};

$pokeImpl = function($i, $a, $xs) use (&$pokeImpl) {
    if ($i >= 0 && $i < \count($xs->value)) {
        $xs->value[$i] = $a;
        return true;
    }
    return false;
};

$lengthImpl = function($xs) use (&$lengthImpl) {
    return \count($xs->value);
};

$popImpl = function($just, $nothing, $xs) use (&$popImpl) {
    return \count($xs->value) > 0 ? $just(array_pop($xs->value)) : $nothing;
};

$pushAllImpl = function($as, $xs) use (&$pushAllImpl) {
    foreach ($as as $a) {
        $xs->value[] = $a;
    }
    return \count($xs->value);
};

$shiftImpl = function($just, $nothing, $xs) use (&$shiftImpl) {
    return \count($xs->value) > 0 ? $just(array_shift($xs->value)) : $nothing;
};

$unshiftAllImpl = function($as, $xs) use (&$unshiftAllImpl) {
    array_unshift($xs->value, ...$as);
    return \count($xs->value);
};

$spliceImpl = function($i, $howMany, $bs, $xs) use (&$spliceImpl) {
    return array_splice($xs->value, $i, $howMany, $bs);
};

$unsafeFreezeImpl = function($xs) use (&$unsafeFreezeImpl) {
    return $xs->value;
};

$unsafeThawImpl = function($xs) use (&$unsafeThawImpl) {
    return (object)["value" => $xs];
};

$freezeImpl = function($xs) use (&$freezeImpl) {
    return $xs->value;
};

$thawImpl = function($xs) use (&$thawImpl) {
    return (object)["value" => $xs];
};

$cloneImpl = function($xs) use (&$cloneImpl) {
    return (object)["value" => $xs->value];
};

$sortByImpl = function($compare, $fromOrdering, $xs) use (&$sortByImpl) {
    \usort($xs->value, function($a, $b) use ($compare, $fromOrdering) {
        return $fromOrdering($compare($a)($b));
    });
    return $xs;
};

$toAssocArrayImpl = function($xs) use (&$toAssocArrayImpl) {
    $n = \count($xs->value);
    $as = [];
    for ($i = 0; $i < $n; $i++) {
        $as[] = (object)["value" => $xs->value[$i], "index" => $i];
    }
    return $as;
};

$pushImpl = function($a, $xs) use (&$pushImpl) {
    $xs->value[] = $a;
    return \count($xs->value);
};

$exports['new'] = $new;
$exports['peekImpl'] = $peekImpl;
$exports['pokeImpl'] = $pokeImpl;
$exports['lengthImpl'] = $lengthImpl;
$exports['popImpl'] = $popImpl;
$exports['pushAllImpl'] = $pushAllImpl;
$exports['shiftImpl'] = $shiftImpl;
$exports['unshiftAllImpl'] = $unshiftAllImpl;
$exports['spliceImpl'] = $spliceImpl;
$exports['unsafeFreezeImpl'] = $unsafeFreezeImpl;
$exports['unsafeThawImpl'] = $unsafeThawImpl;
$exports['freezeImpl'] = $freezeImpl;
$exports['thawImpl'] = $thawImpl;
$exports['cloneImpl'] = $cloneImpl;
$exports['sortByImpl'] = $sortByImpl;
$exports['toAssocArrayImpl'] = $toAssocArrayImpl;
$exports['pushImpl'] = $pushImpl;
return $exports;
