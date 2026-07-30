<?php

$peekImpl = function($i, $xs) use (&$peekImpl) {
    return $xs->value[$i];
};

$pokeImpl = function($i, $a, $xs) use (&$pokeImpl) {
    $xs->value[$i] = $a;
    return null; // pure purescript FFI typically returns undefined/Unit here if not STFn, wait, pokeImpl here is an STFn! STFn3 doesn't return anything useful?
};

$exports['peekImpl'] = $peekImpl;
$exports['pokeImpl'] = $pokeImpl;
return $exports;
