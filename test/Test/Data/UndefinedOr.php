<?php
declare(strict_types=1);

namespace Test\Data\UndefinedOr;

const undefined = null;

function defined(mixed $x): mixed
{
    return $x;
}

function eqUndefinedOrImpl(callable $eq, mixed $a, mixed $b): bool
{
    if ($a === null || $b === null) {
        return $a === $b;
    }
    return $eq($a)($b);
}

function compareUndefinedOrImpl(
    mixed $lt,
    mixed $eq,
    mixed $gt,
    callable $compare,
    mixed $a,
    mixed $b,
): mixed {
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
}
