<?php

$rangeImpl = function ($start, $end) {
    return \range($start, $end);
};

$replicateImpl = function ($count, $value) {
    if ($count < 1) {
        return [];
    }
    return \array_fill(0, $count, $value);
};

$fromFoldableImpl = function ($foldr, $xs) {
    if ($foldr === ($GLOBALS['Data_Foldable_foldrArray'] ?? null) && \is_array($xs)) {
        return $xs;
    }
    $step = function ($x, $acc = null) {
        if (\func_num_args() < 2) {
            return function ($acc) use ($x) {
                $acc[] = $x;
                return $acc;
            };
        }
        $acc[] = $x;
        return $acc;
    };
    $arr = $foldr($step, [], $xs);
    return \array_reverse($arr);
};

$length = function ($xs) {
    return \count($xs);
};

$unconsImpl = function ($empty, $next, $xs) {
    if (\count($xs) === 0) {
        return $empty((object) []);
    }
    return $next($xs[0], \array_slice($xs, 1));
};

$indexImpl = function ($just, $nothing, $xs, $i) {
    return $i < 0 || $i >= \count($xs) ? $nothing : $just($xs[$i]);
};

$findMapImpl = function ($nothing, $isJust, $f, $xs) {
    foreach ($xs as $x) {
        $result = $f($x);
        if ($isJust($result)) {
            return $result;
        }
    }
    return $nothing;
};

$findIndexImpl = function ($just, $nothing, $f, $xs) {
    foreach ($xs as $i => $x) {
        if ($f($x)) {
            return $just($i);
        }
    }
    return $nothing;
};

$findLastIndexImpl = function ($just, $nothing, $f, $xs) {
    for ($i = \count($xs) - 1; $i >= 0; $i--) {
        if ($f($xs[$i])) {
            return $just($i);
        }
    }
    return $nothing;
};

$_insertAt = function ($just, $nothing, $i, $a, $l) {
    if ($i < 0 || $i > \count($l)) {
        return $nothing;
    }
    $l1 = $l;
    \array_splice($l1, $i, 0, [$a]);
    return $just($l1);
};

$_deleteAt = function ($just, $nothing, $i, $l) {
    if ($i < 0 || $i >= \count($l)) {
        return $nothing;
    }
    $l1 = $l;
    \array_splice($l1, $i, 1);
    return $just($l1);
};

$_updateAt = function ($just, $nothing, $i, $a, $l) {
    if ($i < 0 || $i >= \count($l)) {
        return $nothing;
    }
    $l1 = $l;
    $l1[$i] = $a;
    return $just($l1);
};

$reverse = function ($l) {
    return \array_reverse($l);
};

$concat = function ($xss) {
    if (\count($xss) === 0) {
        return [];
    }
    return \array_merge(...$xss);
};

$filterImpl = function ($f, $xs) {
    $res = [];
    foreach ($xs as $x) {
        if ($f($x)) {
            $res[] = $x;
        }
    }
    return $res;
};

$partitionImpl = function ($f, $xs) {
    $yes = [];
    $no = [];
    foreach ($xs as $x) {
        if ($f($x)) {
            $yes[] = $x;
        } else {
            $no[] = $x;
        }
    }
    return (object) ['yes' => $yes, 'no' => $no];
};

$scanlImpl = function ($f, $b, $xs) {
    $acc = $b;
    $out = [];
    foreach ($xs as $x) {
        $acc = $f($acc, $x);
        $out[] = $acc;
    }
    return $out;
};

$scanrImpl = function ($f, $b, $xs) {
    $len = \count($xs);
    $acc = $b;
    $out = \array_fill(0, $len, null);
    for ($i = $len - 1; $i >= 0; $i--) {
        $acc = $f($xs[$i], $acc);
        $out[$i] = $acc;
    }
    return $out;
};

$sortByImpl = function ($compare, $fromOrdering, $xs) {
    if (\count($xs) <= 1) {
        return $xs;
    }
    $out = $xs;
    if (\class_exists(\Data\Ordering\Data_Ordering_LT::class, false)) {
        $lt = \Data\Ordering\Data_Ordering_LT::$instance;
        $eq = \Data\Ordering\Data_Ordering_EQ::$instance;
        $gt = \Data\Ordering\Data_Ordering_GT::$instance;
        if ($fromOrdering($lt) === -1 && $fromOrdering($eq) === 0 && $fromOrdering($gt) === 1) {
            if (isset($GLOBALS['Data_Ord_ordInt']) && $compare === $GLOBALS['Data_Ord_ordInt']->compare) {
                \sort($out, \SORT_NUMERIC);
                return $out;
            }
            \usort($out, static function ($a, $b) use ($compare, $lt, $eq, $gt, $fromOrdering) {
                $o = $compare($a, $b);
                return $o === $lt ? -1 : ($o === $gt ? 1 : ($o === $eq ? 0 : $fromOrdering($o)));
            });
            return $out;
        }
    }
    \usort($out, static function ($a, $b) use ($compare, $fromOrdering) {
        return $fromOrdering($compare($a, $b));
    });
    return $out;
};

$sliceImpl = function ($s, $e, $l) {
    return \array_slice($l, $s, $e - $s);
};

$zipWithImpl = function ($f, $xs, $ys) {
    $l = \min(\count($xs), \count($ys));
    $result = [];
    for ($i = 0; $i < $l; $i++) {
        $result[] = $f($xs[$i], $ys[$i]);
    }
    return $result;
};

$anyImpl = function ($p, $xs) {
    foreach ($xs as $x) {
        if ($p($x)) {
            return true;
        }
    }
    return false;
};

$allImpl = function ($p, $xs) {
    foreach ($xs as $x) {
        if (!$p($x)) {
            return false;
        }
    }
    return true;
};

$unsafeIndexImpl = function ($xs, $n) {
    return $xs[$n];
};

$exports['rangeImpl'] = $rangeImpl;
$exports['replicateImpl'] = $replicateImpl;
$exports['fromFoldableImpl'] = $fromFoldableImpl;
$exports['length'] = $length;
$exports['unconsImpl'] = $unconsImpl;
$exports['indexImpl'] = $indexImpl;
$exports['findMapImpl'] = $findMapImpl;
$exports['findIndexImpl'] = $findIndexImpl;
$exports['findLastIndexImpl'] = $findLastIndexImpl;
$exports['_insertAt'] = $_insertAt;
$exports['_deleteAt'] = $_deleteAt;
$exports['_updateAt'] = $_updateAt;
$exports['reverse'] = $reverse;
$exports['concat'] = $concat;
$exports['filterImpl'] = $filterImpl;
$exports['partitionImpl'] = $partitionImpl;
$exports['scanlImpl'] = $scanlImpl;
$exports['scanrImpl'] = $scanrImpl;
$exports['sortByImpl'] = $sortByImpl;
$exports['sliceImpl'] = $sliceImpl;
$exports['zipWithImpl'] = $zipWithImpl;
$exports['anyImpl'] = $anyImpl;
$exports['allImpl'] = $allImpl;
$exports['unsafeIndexImpl'] = $unsafeIndexImpl;
return $exports;
