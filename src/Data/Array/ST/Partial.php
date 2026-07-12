<?php

$peekImpl = function($i, $xs = null) use (&$peekImpl) {
    if (\func_num_args() < 2) {
        $__args = \func_get_args();
        return function(...$more) use ($__args, &$peekImpl) {

            return $peekImpl(...\array_merge($__args, $more));
        };
    }
    return $xs->value[$i];
};

$pokeImpl = function($i, $a = null, $xs = null) use (&$pokeImpl) {
    if (\func_num_args() < 3) {
        $__args = \func_get_args();
        return function(...$more) use ($__args, &$pokeImpl) {

            return $pokeImpl(...\array_merge($__args, $more));
        };
    }
    $xs->value[$i] = $a;
    return null; // pure purescript FFI typically returns undefined/Unit here if not STFn, wait, pokeImpl here is an STFn! STFn3 doesn't return anything useful?
};

$exports['peekImpl'] = $peekImpl;
$exports['pokeImpl'] = $pokeImpl;
return $exports;
