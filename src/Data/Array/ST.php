<?php

$new = function () {
    return (object) ['value' => []];
};

$peekImpl = function ($just, $nothing, $i, $xs) {
    if ($i >= 0 && $i < \count($xs->value)) {
        return $just === ($GLOBALS['Data_Maybe_Just'] ?? null)
            ? new \Data\Maybe\Data_Maybe_Just($xs->value[$i])
            : $just($xs->value[$i]);
    }
    return $nothing;
};

$pokeImpl = function ($i, $a, $xs) {
    if ($i >= 0 && $i < \count($xs->value)) {
        $xs->value[$i] = $a;
        return true;
    }
    return false;
};

$lengthImpl = function ($xs) {
    return \count($xs->value);
};

$popImpl = function ($just, $nothing, $xs) {
    if (\count($xs->value) > 0) {
        $v = \array_pop($xs->value);
        return $just === ($GLOBALS['Data_Maybe_Just'] ?? null)
            ? new \Data\Maybe\Data_Maybe_Just($v)
            : $just($v);
    }
    return $nothing;
};

$pushAllImpl = function ($as, $xs) {
    foreach ($as as $a) {
        $xs->value[] = $a;
    }
    return \count($xs->value);
};

$shiftImpl = function ($just, $nothing, $xs) {
    if (\count($xs->value) > 0) {
        $v = \array_shift($xs->value);
        return $just === ($GLOBALS['Data_Maybe_Just'] ?? null)
            ? new \Data\Maybe\Data_Maybe_Just($v)
            : $just($v);
    }
    return $nothing;
};

$unshiftAllImpl = function ($as, $xs) {
    array_unshift($xs->value, ...$as);
    return \count($xs->value);
};

$spliceImpl = function ($i, $howMany, $bs, $xs) {
    return array_splice($xs->value, $i, $howMany, $bs);
};

$unsafeFreezeImpl = function ($xs) {
    return $xs->value;
};

$unsafeThawImpl = function ($xs) {
    return (object) ['value' => $xs];
};

$freezeImpl = function ($xs) {
    return $xs->value;
};

$thawImpl = function ($xs) {
    return (object) ['value' => $xs];
};

$cloneImpl = function ($xs) {
    return (object) ['value' => $xs->value];
};

$sortByImpl = function ($compare, $fromOrdering, $xs) {
    if (\count($xs->value) <= 1) {
        return $xs;
    }
    if (\class_exists(\Data\Ordering\Data_Ordering_LT::class, false)) {
        $lt = \Data\Ordering\Data_Ordering_LT::$instance;
        $eq = \Data\Ordering\Data_Ordering_EQ::$instance;
        $gt = \Data\Ordering\Data_Ordering_GT::$instance;
        if ($fromOrdering($lt) === -1 && $fromOrdering($eq) === 0 && $fromOrdering($gt) === 1) {
            if (isset($GLOBALS['Data_Ord_ordInt']) && $compare === $GLOBALS['Data_Ord_ordInt']->compare) {
                \sort($xs->value, \SORT_NUMERIC);
                return $xs;
            }
            \usort($xs->value, static function ($a, $b) use ($compare, $lt, $eq, $gt, $fromOrdering) {
                $o = $compare($a, $b);
                return $o === $lt ? -1 : ($o === $gt ? 1 : ($o === $eq ? 0 : $fromOrdering($o)));
            });
            return $xs;
        }
    }
    \usort($xs->value, static function ($a, $b) use ($compare, $fromOrdering) {
        return $fromOrdering($compare($a, $b));
    });
    return $xs;
};

$toAssocArrayImpl = function ($xs) {
    $n = \count($xs->value);
    $as = [];
    for ($i = 0; $i < $n; $i++) {
        $as[] = (object) ['value' => $xs->value[$i], 'index' => $i];
    }
    return $as;
};

$pushImpl = function ($a, $xs) {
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
