<?php

$new = function() use (&$new) {
    return (object)["value" => []];
};

$peekImpl = function($just, $nothing = null, $i = null, $xs = null) use (&$peekImpl) {
    if (\func_num_args() < 4) {
        $__args = \func_get_args();
        return function(...$more) use ($__args, &$peekImpl) {

            return $peekImpl(...\array_merge($__args, $more));
        };
    }
    return ($i >= 0 && $i < \count($xs->value)) ? $just($xs->value[$i]) : $nothing;
};

$pokeImpl = function($i, $a = null, $xs = null) use (&$pokeImpl) {
    if (\func_num_args() < 3) {
        $__args = \func_get_args();
        return function(...$more) use ($__args, &$pokeImpl) {

            return $pokeImpl(...\array_merge($__args, $more));
        };
    }
    if ($i >= 0 && $i < \count($xs->value)) {
        $xs->value[$i] = $a;
        return true;
    }
    return false;
};

$lengthImpl = function($xs) use (&$lengthImpl) {
    return \count($xs->value);
};

$popImpl = function($just, $nothing = null, $xs = null) use (&$popImpl) {
    if (\func_num_args() < 3) {
        $__args = \func_get_args();
        return function(...$more) use ($__args, &$popImpl) {

            return $popImpl(...\array_merge($__args, $more));
        };
    }
    return \count($xs->value) > 0 ? $just(array_pop($xs->value)) : $nothing;
};

$pushAllImpl = function($as, $xs = null) use (&$pushAllImpl) {
    if (\func_num_args() < 2) {
        $__args = \func_get_args();
        return function(...$more) use ($__args, &$pushAllImpl) {

            return $pushAllImpl(...\array_merge($__args, $more));
        };
    }
    foreach ($as as $a) {
        $xs->value[] = $a;
    }
    return \count($xs->value);
};

$shiftImpl = function($just, $nothing = null, $xs = null) use (&$shiftImpl) {
    if (\func_num_args() < 3) {
        $__args = \func_get_args();
        return function(...$more) use ($__args, &$shiftImpl) {

            return $shiftImpl(...\array_merge($__args, $more));
        };
    }
    return \count($xs->value) > 0 ? $just(array_shift($xs->value)) : $nothing;
};

$unshiftAllImpl = function($as, $xs = null) use (&$unshiftAllImpl) {
    if (\func_num_args() < 2) {
        $__args = \func_get_args();
        return function(...$more) use ($__args, &$unshiftAllImpl) {

            return $unshiftAllImpl(...\array_merge($__args, $more));
        };
    }
    array_unshift($xs->value, ...$as);
    return \count($xs->value);
};

$spliceImpl = function($i, $howMany = null, $bs = null, $xs = null) use (&$spliceImpl) {
    if (\func_num_args() < 4) {
        $__args = \func_get_args();
        return function(...$more) use ($__args, &$spliceImpl) {

            return $spliceImpl(...\array_merge($__args, $more));
        };
    }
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

$sortByImpl = function($compare, $fromOrdering = null, $xs = null) use (&$sortByImpl) {
    if (\func_num_args() < 3) {
        $__args = \func_get_args();
        return function(...$more) use ($__args, &$sortByImpl) {

            return $sortByImpl(...\array_merge($__args, $more));
        };
    }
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

$pushImpl = function($a, $xs = null) use (&$pushImpl) {
    if (\func_num_args() < 2) {
        $__args = \func_get_args();
        return function(...$more) use ($__args, &$pushImpl) {

            return $pushImpl(...\array_merge($__args, $more));
        };
    }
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
